<?php
header('Access-Control-Allow-Origin: *'); //svi mogu koristiti
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

// Database configuration
$host = getenv('DB_HOST') ?: 'mysql';
$dbname = getenv('DB_NAME') ?: 'todolist';
$username = getenv('DB_USER') ?: 'root';
$password = getenv('DB_PASSWORD') ?: 'superVarnoGeslo';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Database connection failed: ' . $e->getMessage()]);
    exit();
}

$method = $_SERVER['REQUEST_METHOD'];
$request = explode('/', trim($_SERVER['PATH_INFO'] ?? '', '/'));
$endpoint = $request[0] ?? '';

switch ($endpoint) {
    case 'tasks':
        handleTasks($pdo, $method);
        break;
    case 'task':
        handleSingleTask($pdo, $method);
        break;
    default:
        http_response_code(404);
        echo json_encode(['error' => 'Endpoint not found']);
        break;
}

function handleTasks($pdo, $method) {
    switch ($method) {
        case 'GET':
            getAllTasks($pdo);
            break;
        case 'POST':
            createTask($pdo);
            break;
        case 'DELETE':
            deleteAllTasks($pdo);
            break;
        default:
            http_response_code(405);
            echo json_encode(['error' => 'Method not allowed']);
            break;
    }
}

function handleSingleTask($pdo, $method) {
    switch ($method) {
        case 'PUT':
            updateTask($pdo);
            break;
        case 'DELETE':
            deleteTask($pdo);
            break;
        default:
            http_response_code(405);
            echo json_encode(['error' => 'Method not allowed']);
            break;
    }
}

function getAllTasks($pdo) {
    try {
        $stmt = $pdo->query("SELECT * FROM tasks ORDER BY day, hour");
        $tasks = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        $formatted = [];
        foreach ($tasks as $task) {
            if (!isset($formatted[$task['day']])) {
                $formatted[$task['day']] = [];
            }
            $formatted[$task['day']][$task['hour']] = $task['task_name'];
        }
        
        echo json_encode($formatted);
    } catch (PDOException $e) {
        http_response_code(500);
        echo json_encode(['error' => 'Failed to retrieve tasks: ' . $e->getMessage()]);
    }
}

function createTask($pdo) {
    $data = json_decode(file_get_contents('php://input'), true);
    
    if (!isset($data['day']) || !isset($data['hour']) || !isset($data['task_name'])) {
        http_response_code(400);
        echo json_encode(['error' => 'Missing required fields: day, hour, task_name']);
        return;
    }
    
    try {
        // Check if task exists
        $stmt = $pdo->prepare("SELECT id FROM tasks WHERE day = ? AND hour = ?");
        $stmt->execute([$data['day'], $data['hour']]);
        
        if ($stmt->fetch()) {
            // Update existing task
            $stmt = $pdo->prepare("UPDATE tasks SET task_name = ? WHERE day = ? AND hour = ?");
            $stmt->execute([$data['task_name'], $data['day'], $data['hour']]);
        } else {
            // Insert new task
            $stmt = $pdo->prepare("INSERT INTO tasks (day, hour, task_name) VALUES (?, ?, ?)");
            $stmt->execute([$data['day'], $data['hour'], $data['task_name']]);
        }
        
        echo json_encode(['success' => true, 'message' => 'Task created/updated successfully']);
    } catch (PDOException $e) {
        http_response_code(500);
        echo json_encode(['error' => 'Failed to create task: ' . $e->getMessage()]);
    }
}

function updateTask($pdo) {
    $data = json_decode(file_get_contents('php://input'), true);
    
    if (!isset($data['day']) || !isset($data['hour']) || !isset($data['task_name'])) {
        http_response_code(400);
        echo json_encode(['error' => 'Missing required fields: day, hour, task_name']);
        return;
    }
    
    try {
        $stmt = $pdo->prepare("UPDATE tasks SET task_name = ? WHERE day = ? AND hour = ?");
        $stmt->execute([$data['task_name'], $data['day'], $data['hour']]);
        
        if ($stmt->rowCount() > 0) {
            echo json_encode(['success' => true, 'message' => 'Task updated successfully']);
        } else {
            http_response_code(404);
            echo json_encode(['error' => 'Task not found']);
        }
    } catch (PDOException $e) {
        http_response_code(500);
        echo json_encode(['error' => 'Failed to update task: ' . $e->getMessage()]);
    }
}

function deleteTask($pdo) {
    $data = json_decode(file_get_contents('php://input'), true);
    
    if (!isset($data['day']) || !isset($data['hour'])) {
        http_response_code(400);
        echo json_encode(['error' => 'Missing required fields: day, hour']);
        return;
    }
    
    try {
        $stmt = $pdo->prepare("DELETE FROM tasks WHERE day = ? AND hour = ?");
        $stmt->execute([$data['day'], $data['hour']]);
        
        if ($stmt->rowCount() > 0) {
            echo json_encode(['success' => true, 'message' => 'Task deleted successfully']);
        } else {
            http_response_code(404);
            echo json_encode(['error' => 'Task not found']);
        }
    } catch (PDOException $e) {
        http_response_code(500);
        echo json_encode(['error' => 'Failed to delete task: ' . $e->getMessage()]);
    }
}

function deleteAllTasks($pdo) {
    try {
        $pdo->exec("DELETE FROM tasks");
        echo json_encode(['success' => true, 'message' => 'All tasks deleted successfully']);
    } catch (PDOException $e) {
        http_response_code(500);
        echo json_encode(['error' => 'Failed to delete all tasks: ' . $e->getMessage()]);
    }
}