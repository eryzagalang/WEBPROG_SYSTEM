<?php
include "db/db_connect.php"; // include database connection

// Check if ID is provided in the URL
if (isset($_GET['Item_name'])) {
    $id = $_GET['Item_name'];

    // Fetch student data by ID
    $sql = "SELECT * FROM ronald_db WHERE Item_name = $id";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $item = $result->fetch_assoc(); // fetch data
    } else {
        echo "<div class='alert alert-danger text-center'>Student not found!</div>";
        exit;
    }
}

// Handle form update
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $item_name = $_POST['Item_name']; 
    $category = $_POST['Category']; 
    $quantity = $_POST['Quantity']; 
    $unit_price = $_POST['Unit_price']; 
    $total_value = $_POST['Total_value'];

    // Update query
    $sql = "UPDATE ronald_db 
            SET Item_name='$item_name', Category='$category', Quantity='$quantity', Unit_price='$unit_price', Total_value='$total_value'
            WHERE Item_name='$id'";

    if ($conn->query($sql) === TRUE) {
        echo "<div class='alert alert-success text-center'>Student updated successfully!</div>";
        // Optional: redirect back to index
        header("Location: index.php"); exit;
    } else {
        echo "<div class='alert alert-danger text-center'>Error: " . $conn->error . "</div>";
    }
}
?>

 <!-- Main Content -->
    <div class="main-content">
        <div class="top-bar">
            <h1 class="page-header-title">
                📦 Inventory Management
            </h1>
            <button class="logout-btn" onclick="alert('Logout functionality')">Logout</button>
        </div>
        
        <div class="content-area">
            <div class="stats-bar">
                <div class="stat-box">
                    <div class="stat-value" id="totalItems">0</div>
                    <div class="stat-label">Total Items</div>
                </div>
                <div class="stat-box">
                    <div class="stat-value" id="lowStockCount">0</div>
                    <div class="stat-label">Low Stock Items</div>
                </div>
                <div class="stat-box">
                    <div class="stat-value" id="totalValue">₱0</div>
                    <div class="stat-label">Total Inventory Value</div>
                </div>
            </div>
            
            <div class="container">
                <div class="card">
                    <div class="card-header">
                        ➕ Add New Item
                    </div>
                    <div class="card-body">
                        <div id="alertContainer"></div>
                        <form id="inventoryForm">
                            <div class="form-group">
                                <label class="form-label">Item Name</label>
                                <input type="text" id="itemName" class="form-control" 
                                       placeholder="e.g., Rice" required>
                            </div>
                            
                            <div class="form-group">
                                <label class="form-label">Category</label>
                                <select id="category" class="form-control" required>
                                    <option value="">Select Category</option>
                                    <option value="Grains">Grains</option>
                                    <option value="Meat">Meat</option>
                                    <option value="Vegetables">Vegetables</option>
                                    <option value="Condiments">Condiments</option>
                                    <option value="Dairy">Dairy</option>
                                    <option value="Others">Others</option>
                                </select>
                            </div>
                            
                            <div class="form-group">
                                <label class="form-label">Quantity</label>
                                <input type="text" id="quantity" class="form-control" 
                                       placeholder="e.g., 50kg" min="0" required>
                            </div>
        
                            
                            <div class="form-group">
                                <label class="form-label">Unit Price (₱)</label>
                                <input type="number" id="price" class="form-control" 
                                       placeholder="e.g., 50" step="0.01" min="0" required>
                            </div>
                            
                            <div class="form-group">
                                <label class="form-label">Low Stock Threshold</label>
                                <input type="number" id="threshold" class="form-control" 
                                       placeholder="e.g., 10" min="0" required>
                            </div>
                            
                            <button type="submit" class="submit-btn">Add Item</button>
                        </form>
                    </div>
                </div>
                
                <div class="card">
                    <div class="card-header">
                        📋 Inventory List
                    </div>
                    <div class="card-body">
                        <div class="search-box">
                            <input type="text" id="searchInput" class="search-input" 
                                   placeholder="🔍 Search items...">
                        </div>
                        <div class="table-container">
                            <table class="inventory-table">
                                <thead>
                                    <tr>
                                        <th><?php echo $item_name ["Item Name"]; ?></th>
                                        <th><?php echo $category ["Category"]; ?></th>
                                        <th><?php echo $quantity ["Quantity"]; ?></th>
                                        <th><?php echo $unit_price ["Unit_Price"]; ?></th>
                                        <th><?php echo $total_value ["Total_Value"]; ?></th>
                                        <th>Status</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody id="inventoryTableBody"></tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        const inventory = {
            'rice': {
                name: 'Rice',
                category: 'Grains',
                quantity: 5,
                unit: 'kg',
                price: 50,
                threshold: 10
            },
            'cooking-oil': {
                name: 'Cooking Oil',
                category: 'Condiments',
                quantity: 3,
                unit: 'L',
                price: 120,
                threshold: 5
            },
            'soy-sauce': {
                name: 'Soy Sauce',
                category: 'Condiments',
                quantity: 7,
                unit: 'bottle',
                price: 45,
                threshold: 10
            },
            'chicken': {
                name: 'Chicken',
                category: 'Meat',
                quantity: 2,
                unit: 'kg',
                price: 180,
                threshold: 5
            },
            'eggs': {
                name: 'Eggs',
                category: 'Dairy',
                quantity: 4,
                unit: 'dozen',
                price: 90,
                threshold: 8
            }
        };

        function updateStats() {
            const totalItems = Object.keys(inventory).length;
            const lowStockCount = Object.values(inventory).filter(item => item.quantity <= item.threshold).length;
            const totalValue = Object.values(inventory).reduce((sum, item) => sum + (item.quantity * item.price), 0);
            
            document.getElementById('totalItems').textContent = totalItems;
            document.getElementById('lowStockCount').textContent = lowStockCount;
            document.getElementById('totalValue').textContent = '₱' + totalValue.toLocaleString();
        }

        function getStockStatus(item) {
            if (item.quantity <= item.threshold) {
                return '<span class="stock-status stock-low">Low Stock</span>';
            } else if (item.quantity <= item.threshold * 2) {
                return '<span class="stock-status stock-medium">Medium</span>';
            } else {
                return '<span class="stock-status stock-good">Good</span>';
            }
        }

        function renderInventoryTable(filter = '') {
            const tbody = document.getElementById('inventoryTableBody');
            const filteredItems = Object.entries(inventory)
                .filter(([key, item]) => 
                    item.name.toLowerCase().includes(filter.toLowerCase()) ||
                    item.category.toLowerCase().includes(filter.toLowerCase())
                );
            
            if (filteredItems.length === 0) {
                tbody.innerHTML = '<tr><td colspan="7" style="text-align:center;padding:30px;color:#999;">No items found</td></tr>';
                return;
            }
            
            const html = filteredItems.map(([key, item]) => {
                const totalValue = item.quantity * item.price;
                return `
                    <tr>
                        <td>${item.name}</td>
                        <td>${item.category}</td>
                        <td>${item.quantity} ${item.unit}</td>
                        <td>₱${item.price.toFixed(2)}</td>
                        <td>₱${totalValue.toFixed(2)}</td>
                        <td>${getStockStatus(item)}</td>
                        <td>
                            <button class="action-btn" onclick="editItem('${key}')">Edit</button>
                            <button class="action-btn delete" onclick="deleteItem('${key}')">Delete</button>
                        </td>
                    </tr>
                `;
            }).join('');
            
            tbody.innerHTML = html;
        }

        function showAlert(message) {
            const alertContainer = document.getElementById('alertContainer');
            alertContainer.innerHTML = `
                <div class="alert alert-success">
                    ${message}
                </div>
            `;
            
            setTimeout(() => {
                alertContainer.innerHTML = '';
            }, 3000);
        }

        function editItem(key) {
            const item = inventory[key];
            if (!item) return;
            
            document.getElementById('itemName').value = item.name;
            document.getElementById('category').value = item.category;
            document.getElementById('quantity').value = item.quantity;
            document.getElementById('unit').value = item.unit;
            document.getElementById('price').value = item.price;
            document.getElementById('threshold').value = item.threshold;
            
            delete inventory[key];
            updateStats();
            renderInventoryTable(document.getElementById('searchInput').value);
        }

        function deleteItem(key) {
            if (confirm('Are you sure you want to delete this item?')) {
                delete inventory[key];
                showAlert('✅ Item deleted successfully!');
                updateStats();
                renderInventoryTable(document.getElementById('searchInput').value);
            }
        }

        document.getElementById('inventoryForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            const name = document.getElementById('itemName').value.trim();
            const category = document.getElementById('category').value;
            const quantity = parseInt(document.getElementById('quantity').value);
            const unit = document.getElementById('unit').value.trim();
            const price = parseFloat(document.getElementById('price').value);
            const threshold = parseInt(document.getElementById('threshold').value);
            
            const key = name.toLowerCase().replace(/\s+/g, '-');
            
            inventory[key] = {
                name: name,
                category: category,
                quantity: quantity,
                unit: unit,
                price: price,
                threshold: threshold
            };
            
            showAlert('✅ Item added successfully!');
            updateStats();
            renderInventoryTable(document.getElementById('searchInput').value);
            
            this.reset();
        });

        document.getElementById('searchInput').addEventListener('input', function(e) {
            renderInventoryTable(e.target.value);
        });

        updateStats();
        renderInventoryTable();
    </script>
</body>
</html>