<?php
// src/api/properties.php
session_start();
require_once '../config/database.php';
require_once '../utils/helpers.php';

header('Content-Type: application/json');

// === PUBLIC: List all available properties (NO AUTH) ===
if (isset($_GET['action']) && $_GET['action'] === 'public_list') {
    $query = "
        SELECT p.*, 
               (SELECT image_path FROM property_images 
                WHERE property_id = p.id AND is_primary = 1 LIMIT 1) AS primary_image
        FROM properties p
        WHERE p.status = 'available'
        ORDER BY p.created_at DESC
    ";
    $stmt = $pdo->query($query);
    $properties = $stmt->fetchAll(PDO::FETCH_ASSOC);

    foreach ($properties as &$p) {
        $p['features'] = json_decode($p['features'], true) ?: [];
    }

    echo json_encode($properties);
    exit;
}

// === RESTRICTED: Only for logged-in AGENTS ===
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'agent') {
    http_response_code(403);
    echo json_encode(['error' => 'Unauthorized']);
    exit;
}

$agentId = $_SESSION['user_id'];
$action = $_GET['action'] ?? $_POST['action'] ?? '';

switch ($action) {

    // === PUBLIC PROPERTY LIST ===
    case 'list':
    case 'agent_list':
        $stmt = $pdo->prepare("
            SELECT p.*, 
                   (SELECT image_path FROM property_images WHERE property_id = p.id AND is_primary = 1) as primary_image
            FROM properties p 
            WHERE p.agent_id = ?
            ORDER BY p.created_at DESC
        ");
        $stmt->execute([$agentId]);
        $props = $stmt->fetchAll();
        foreach ($props as &$p) {
            $p['features'] = json_decode($p['features'], true) ?: [];
        }
        echo json_encode($props);
        break;

    // === LIST AGENT'S PROPERTIES ===

    // === CREATE NEW PROPERTY ===
    case 'create':
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            echo json_encode(['error' => 'Invalid method']);
            break;
        }

        $title = trim($_POST['title'] ?? '');
        $price = floatval($_POST['price'] ?? 0);
        $location = trim($_POST['location'] ?? '');
        $bedrooms = intval($_POST['bedrooms'] ?? 1);
        $bathrooms = intval($_POST['bathrooms'] ?? 1);
        $property_type = $_POST['property_type'] ?? 'Duplex';
        $type = $_POST['type'] ?? 'sale'; // sale or rent
        $description = trim($_POST['description'] ?? '');
        $features = !empty($_POST['features']) ? json_encode(explode(',', str_replace(' ', '', $_POST['features']))) : '[]';

        if (empty($title) || $price <= 0 || empty($location)) {
            echo json_encode(['error' => 'Missing required fields']);
            break;
        }

        // Insert property
        $stmt = $pdo->prepare("
            INSERT INTO properties 
            (agent_id, title, slug, type, property_type, price, location, bedrooms, bathrooms, description, features)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
        ");
        $slug = createSlug($title);
        $stmt->execute([
            $agentId, $title, $slug, $type, $property_type,
            $price, $location, $bedrooms, $bathrooms, $description, $features
        ]);
        $propertyId = $pdo->lastInsertId();

        // Handle Image Uploads
        if (!empty($_FILES['images']['name'][0])) {
            $uploadDir = '../../public/uploads/properties/';
            if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);

            foreach ($_FILES['images']['tmp_name'] as $key => $tmpName) {
                if ($_FILES['images']['error'][$key] !== UPLOAD_ERR_OK) continue;

                $fileName = $_FILES['images']['name'][$key];
                $fileExt = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
                $allowed = ['jpg', 'jpeg', 'png', 'webp'];

                if (!in_array($fileExt, $allowed)) continue;

                $newFileName = $propertyId . '_' . uniqid() . '.' . $fileExt;
                $destPath = $uploadDir . $newFileName;

                // Resize & Optimize (using Intervention Image)
                try {
                    $image = \Intervention\Image\Facades\Image::make($tmpName);
                    $image->resize(1200, null, function ($constraint) {
                        $constraint->aspectRatio();
                        $constraint->upsize();
                    });
                    $image->encode('webp', 85);
                    $image->save($destPath);
                } catch (Exception $e) {
                    continue; // fallback to original
                }

                // Save to DB
                $isPrimary = $key === 0 ? 1 : 0;
                $stmt = $pdo->prepare("INSERT INTO property_images (property_id, image_path, is_primary) VALUES (?, ?, ?)");
                $stmt->execute([$propertyId, 'uploads/properties/' . $newFileName, $isPrimary]);
            }
        }

        echo json_encode(['success' => true, 'property_id' => $propertyId]);
        break;

    // === DELETE PROPERTY ===
    case 'delete':
        $id = intval($_GET['id'] ?? 0);
        if ($id <= 0) {
            echo json_encode(['error' => 'Invalid ID']);
            break;
        }

        // Verify ownership
        $stmt = $pdo->prepare("SELECT id FROM properties WHERE id = ? AND agent_id = ?");
        $stmt->execute([$id, $agentId]);
        if (!$stmt->fetch()) {
            echo json_encode(['error' => 'Not found or unauthorized']);
            break;
        }

        // Delete images from disk
        $stmt = $pdo->prepare("SELECT image_path FROM property_images WHERE property_id = ?");
        $stmt->execute([$id]);
        foreach ($stmt->fetchAll() as $img) {
            $file = '../../public/' . $img['image_path'];
            if (file_exists($file)) unlink($file);
        }

        // Delete from DB
        $pdo->prepare("DELETE FROM property_images WHERE property_id = ?")->execute([$id]);
        $pdo->prepare("DELETE FROM properties WHERE id = ?")->execute([$id]);

        echo json_encode(['success' => true]);
        break;

    // === GET PROPERTY (GET) ===
    case 'get':
        $id = intval($_GET['id']);
        $stmt = $pdo->prepare("SELECT * FROM properties WHERE id = ? AND agent_id = ?");
        $stmt->execute([$id, $agentId]);
        $prop = $stmt->fetch();
        if ($prop) {
            $prop['features'] = json_decode($prop['features'], true);
            echo json_encode($prop);
        } else {
            http_response_code(404);
            echo json_encode(['error' => 'Not found']);
        }
        break;

    // === UPDATE PROPERTY (EDIT) ===
    case 'update':
        $id = intval($_POST['property_id']);
        // Validate ownership
        $stmt = $pdo->prepare("SELECT id FROM properties WHERE id = ? AND agent_id = ?");
        $stmt->execute([$id, $agentId]);
        if (!$stmt->fetch()) {
            echo json_encode(['error' => 'Unauthorized']);
            break;
        }

        $title = trim($_POST['title']);
        $price = floatval($_POST['price']);
        $features = !empty($_POST['features']) ? json_encode(explode(',', str_replace(' ', '', $_POST['features']))) : '[]';

        $stmt = $pdo->prepare("
            UPDATE properties SET 
            title=?, price=?, location=?, bedrooms=?, bathrooms=?, 
            property_type=?, type=?, description=?, features=?
            WHERE id=?
        ");
        $stmt->execute([
            $title, $price, $_POST['location'], $_POST['bedrooms'], $_POST['bathrooms'],
            $_POST['property_type'], $_POST['type'], $_POST['description'], $features, $id
        ]);

        echo json_encode(['success' => true]);
        break;

    default:
        echo json_encode(['error' => 'Invalid action']);
}
?>