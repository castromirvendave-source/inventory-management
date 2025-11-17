<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: index.html");
    exit();
}

$conn = new mysqli('localhost', 'root', '', 'inventory_db');
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Handle adding items
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_item'])) {
    $name = trim($_POST['name']);
    $quantity = (int)$_POST['quantity'];
    $price = (float)$_POST['price'];
    $description = trim($_POST['description']);
    
    if ($name && $quantity >= 0 && $price >= 0) {
        $stmt = $conn->prepare("INSERT INTO inventory (name, quantity, price, description) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("sids", $name, $quantity, $price, $description);
        $stmt->execute();
        $stmt->close();
    }
}

// Handle editing items
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['edit_item'])) {
    $id = (int)$_POST['edit_id'];
    $name = trim($_POST['edit_name']);
    $quantity = (int)$_POST['edit_quantity'];
    $price = (float)$_POST['edit_price'];
    $description = trim($_POST['edit_description']);
    
    if ($id && $name && $quantity >= 0 && $price >= 0) {
        $stmt = $conn->prepare("UPDATE inventory SET name = ?, quantity = ?, price = ?, description = ? WHERE id = ?");
        $stmt->bind_param("sidsi", $name, $quantity, $price, $description, $id);
        $stmt->execute();
        $stmt->close();
    }
}

// Handle deleting items
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $stmt = $conn->prepare("DELETE FROM inventory WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();
    header("Location: dashboard.php"); // Refresh page
    exit();
}

// Fetch inventory with optional search
$search = isset($_GET['search']) ? trim($_GET['search']) : '';
$query = "SELECT * FROM inventory";
if ($search) {
    $query .= " WHERE name LIKE ?";
    $stmt = $conn->prepare($query);
    $searchParam = "%$search%";
    $stmt->bind_param("s", $searchParam);
    $stmt->execute();
    $result = $stmt->get_result();
} else {
    $result = $conn->query($query);
}

// Calculate stats
$totalItems = $result->num_rows;
$totalValue = 0;
$lowStock = 0;
$items = [];
while ($row = $result->fetch_assoc()) {
    $items[] = $row;
    $totalValue += $row['quantity'] * $row['price'];
    if ($row['quantity'] < 5) $lowStock++;
}
$result->data_seek(0); // Reset for table display
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Inventory Management</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="style.css">
    <style>
        /* Additional styles for dashboard */
        .stats { display: flex; justify-content: space-around; margin-bottom: 20px; }
        .stat-card { background: #f8f9fa; padding: 15px; border-radius: 8px; text-align: center; flex: 1; margin: 0 5px; }
        .stat-card h3 { margin: 0; color: #667eea; }
        .search-bar { margin-bottom: 20px; }
        .search-bar input { width: 100%; padding: 10px; border-radius: 8px; border: 1px solid #ddd; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { padding: 12px; text-align: left; border-bottom: 1px solid #ddd; }
        th { background: #667eea; color: white; cursor: pointer; }
        .low-stock { color: #e74c3c; font-weight: bold; }
        .actions { display: flex; gap: 10px; }
        .btn { padding: 8px 12px; border: none; border-radius: 5px; cursor: pointer; font-size: 0.9rem; }
        .btn-edit { background: #ffc107; color: white; }
        .btn-delete { background: #dc3545; color: white; }
        .modal { display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); justify-content: center; align-items: center; }
        .modal-content { background: white; padding: 20px; border-radius: 8px; width: 90%; max-width: 400px; }
        .modal input { width: 100%; margin-bottom: 10px; padding: 8px; }
        
        /* Scrolling fix */
        .login-card {
            max-height: 90vh; /* Limit card height to 90% of viewport */
            overflow-y: auto; /* Enable vertical scrolling inside the card */
            overflow-x: hidden; /* Prevent horizontal scroll */
        }
    </style>
</head>
<body>
    <div class="overlay">
        <div class="login-card" style="max-width: 1000px; padding: 30px;">
            <div class="logo">
                <i class="fas fa-tachometer-alt"></i>
                <h1>Admin Dashboard</h1>
                <p>Welcome, <?php echo htmlspecialchars($_SESSION['admin']); ?>! <a href="logout.php" style="color: #667eea;">Logout</a></p>
            </div>
            
            <!-- Stats Summary -->
            <div class="stats">
                <div class="stat-card">
                    <h3><?php echo $totalItems; ?></h3>
                    <p>Total Items</p>
                </div>
                <div class="stat-card">
                    <h3>$<?php echo number_format($totalValue, 2); ?></h3>
                    <p>Total Value</p>
                </div>
                <div class="stat-card">
                    <h3><?php echo $lowStock; ?></h3>
                    <p>Low Stock (<5)</p>
                </div>
            </div>
            
            <!-- Add Item Form -->
            <h2><i class="fas fa-plus"></i> Add New Item</h2>
            <form method="POST" style="margin-bottom: 30px;">
                <div class="input-group">
                    <i class="fas fa-tag"></i>
                    <input type="text" name="name" placeholder="Item Name" required>
                </div>
                <div class="input-group">
                    <i class="fas fa-hashtag"></i>
                    <input type="number" name="quantity" placeholder="Quantity" min="0" required>
                </div>
                <div class="input-group">
                    <i class="fas fa-dollar-sign"></i>
                    <input type="number" step="0.01" name="price" placeholder="Price" min="0" required>
                </div>
                <textarea name="description" placeholder="Description" style="width: 100%; padding: 10px; border-radius: 8px; border: 1px solid #ddd; margin-bottom: 10px;"></textarea>
                <button type="submit" name="add_item" class="btn-submit"><i class="fas fa-save"></i> Add Item</button>
            </form>
            
            <!-- Search Bar -->
            <div class="search-bar">
                <input type="text" id="searchInput" placeholder="Search items by name..." value="<?php echo htmlspecialchars($search); ?>">
            </div>
            
            <!-- Inventory Table -->
            <h2><i class="fas fa-list"></i> Inventory List</h2>
            <table id="inventoryTable">
                <thead>
                    <tr>
                        <th data-sort="id">ID <i class="fas fa-sort"></i></th>
                        <th data-sort="name">Name <i class="fas fa-sort"></i></th>
                        <th data-sort="quantity">Quantity <i class="fas fa-sort"></i></th>
                        <th data-sort="price">Price <i class="fas fa-sort"></i></th>
                        <th>Description</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($items as $row): ?>
                        <tr>
                            <td><?php echo $row['id']; ?></td>
                            <td><?php echo htmlspecialchars($row['name']); ?></td>
                            <td class="<?php echo $row['quantity'] < 5 ? 'low-stock' : ''; ?>"><?php echo $row['quantity']; ?></td>
                            <td>$<?php echo number_format($row['price'], 2); ?></td>
                            <td><?php echo htmlspecialchars($row['description']); ?></td>
                            <td class="actions">
                                <button class="btn btn-edit" onclick="openEditModal(<?php echo $row['id']; ?>, '<?php echo addslashes($row['name']); ?>', <?php echo $row['quantity']; ?>, <?php echo $row['price']; ?>, '<?php echo addslashes($row['description']); ?>')"><i class="fas fa-edit"></i> Edit</button>
                                <a href="?delete=<?php echo $row['id']; ?>" class="btn btn-delete" onclick="return confirm('Are you sure you want to delete this item?')"><i class="fas fa-trash"></i> Delete</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
    
    <!-- Edit Modal -->
    <div id="editModal" class="modal">
        <div class="modal-content">
            <h3>Edit Item</h3>
            <form method="POST">
                <input type="hidden" name="edit_id" id="editId">
                <input type="text" name="edit_name" id="editName" placeholder="Name" required>
                <input type="number" name="edit_quantity" id="editQuantity" placeholder="Quantity" min="0" required>
                <input type="number" step="0.01" name="edit_price" id="editPrice" placeholder="Price" min="0" required>
                <textarea name="edit_description" id="editDescription" placeholder="Description"></textarea>
                <button type="submit" name="edit_item" class="btn-submit">Update</button>
                <button type="button" onclick="closeEditModal()" class="btn" style="background: #6c757d;">Cancel</button>
            </form>
        </div>
    </div>
    
    <script>
        // Search functionality
        document.getElementById('searchInput').addEventListener('input', function() {
            const filter = this.value.toLowerCase();
            const rows = document.querySelectorAll('#inventoryTable tbody tr');
            rows.forEach(row => {
                const name = row.cells[1].textContent.toLowerCase();
                row.style.display = name.includes(filter) ? '' : 'none';
            });
        });
        
        // Table sorting
        document.querySelectorAll('th[data-sort]').forEach(th => {
            th.addEventListener('click', function() {
                const table = document.getElementById('inventoryTable');
                const tbody = table.querySelector('tbody');
                const rows = Array.from(tbody.rows);
                const sortBy = this.dataset.sort;
                const dir = this.classList.contains('asc') ? -1 : 1;
                this.classList.toggle('asc');
                
                rows.sort((a, b) => {
                    const aVal = a.cells[Array.from(th.parentNode.children).indexOf(th)].textContent;
                    const bVal = b.cells[Array.from(th.parentNode.children).indexOf(th)].textContent;
                    return dir * (aVal > bVal ? 1 : -1);
                });
                rows.forEach(row => tbody.appendChild(row));
            });
        });
        
        // Edit modal functions
        function openEditModal(id, name, quantity, price, description) {
            document.getElementById('editId').value = id;
            document.getElementById('editName').value = name;
            document.getElementById('editQuantity').value = quantity;
            document.getElementById('editPrice').value = price;
            document.getElementById('editDescription').value = description;
            document.getElementById('editModal').style.display = 'flex';
        }
        
        function closeEditModal() {
            document.getElementById('editModal').style.display = 'none';
        }
    </script>
</body>
</html>

<?php $conn->close(); ?>