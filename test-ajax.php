<?php
// Test AJAX functionality
session_start();
require_once 'config/database.php';
require_once 'includes/functions.php';

// Simulate logged in user
$_SESSION['user_id'] = 1;
$_SESSION['username'] = 'admin';

?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Test AJAX - Alat Kesehatan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body>
    <div class="container py-5">
        <h2>Test AJAX Functionality</h2>
        
        <div class="row">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        <h5>Test Add to Cart</h5>
                    </div>
                    <div class="card-body">
                        <button class="btn btn-primary" onclick="testAddToCart()">
                            <i class="fas fa-cart-plus"></i> Test Add to Cart
                        </button>
                        <div id="addToCartResult" class="mt-3"></div>
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        <h5>Test Update Cart</h5>
                    </div>
                    <div class="card-body">
                        <button class="btn btn-warning" onclick="testUpdateCart()">
                            <i class="fas fa-edit"></i> Test Update Cart
                        </button>
                        <div id="updateCartResult" class="mt-3"></div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="row mt-4">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        <h5>Test Remove from Cart</h5>
                    </div>
                    <div class="card-body">
                        <button class="btn btn-danger" onclick="testRemoveFromCart()">
                            <i class="fas fa-trash"></i> Test Remove from Cart
                        </button>
                        <div id="removeFromCartResult" class="mt-3"></div>
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        <h5>Test Direct AJAX</h5>
                    </div>
                    <div class="card-body">
                        <button class="btn btn-info" onclick="testDirectAjax()">
                            <i class="fas fa-link"></i> Test Direct AJAX
                        </button>
                        <div id="directAjaxResult" class="mt-3"></div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="mt-4">
            <a href="products.php" class="btn btn-success">
                <i class="fas fa-shopping-bag"></i> Go to Products Page
            </a>
            <a href="index.php" class="btn btn-secondary">
                <i class="fas fa-home"></i> Go to Homepage
            </a>
        </div>
    </div>

    <script>
        function testAddToCart() {
            const resultDiv = document.getElementById('addToCartResult');
            resultDiv.innerHTML = '<div class="spinner-border spinner-border-sm" role="status"></div> Testing...';
            
            fetch('ajax/add-to-cart.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({
                    product_id: 1,
                    quantity: 1
                })
            })
            .then(response => {
                console.log('Response status:', response.status);
                console.log('Response headers:', response.headers);
                return response.text();
            })
            .then(text => {
                console.log('Raw response:', text);
                try {
                    const data = JSON.parse(text);
                    if (data.success) {
                        resultDiv.innerHTML = '<div class="alert alert-success">✅ ' + data.message + '</div>';
                    } else {
                        resultDiv.innerHTML = '<div class="alert alert-danger">❌ ' + data.message + '</div>';
                    }
                } catch (e) {
                    resultDiv.innerHTML = '<div class="alert alert-danger">❌ JSON Parse Error: ' + e.message + '<br>Raw response: ' + text.substring(0, 200) + '...</div>';
                }
            })
            .catch(error => {
                console.error('Error:', error);
                resultDiv.innerHTML = '<div class="alert alert-danger">❌ Network Error: ' + error.message + '</div>';
            });
        }
        
        function testUpdateCart() {
            const resultDiv = document.getElementById('updateCartResult');
            resultDiv.innerHTML = '<div class="spinner-border spinner-border-sm" role="status"></div> Testing...';
            
            fetch('ajax/update-cart-quantity.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({
                    cart_id: 1,
                    quantity: 2
                })
            })
            .then(response => response.text())
            .then(text => {
                try {
                    const data = JSON.parse(text);
                    if (data.success) {
                        resultDiv.innerHTML = '<div class="alert alert-success">✅ ' + data.message + '</div>';
                    } else {
                        resultDiv.innerHTML = '<div class="alert alert-danger">❌ ' + data.message + '</div>';
                    }
                } catch (e) {
                    resultDiv.innerHTML = '<div class="alert alert-danger">❌ JSON Parse Error: ' + e.message + '<br>Raw response: ' + text.substring(0, 200) + '...</div>';
                }
            })
            .catch(error => {
                resultDiv.innerHTML = '<div class="alert alert-danger">❌ Network Error: ' + error.message + '</div>';
            });
        }
        
        function testRemoveFromCart() {
            const resultDiv = document.getElementById('removeFromCartResult');
            resultDiv.innerHTML = '<div class="spinner-border spinner-border-sm" role="status"></div> Testing...';
            
            fetch('ajax/remove-from-cart.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({
                    cart_id: 1
                })
            })
            .then(response => response.text())
            .then(text => {
                try {
                    const data = JSON.parse(text);
                    if (data.success) {
                        resultDiv.innerHTML = '<div class="alert alert-success">✅ ' + data.message + '</div>';
                    } else {
                        resultDiv.innerHTML = '<div class="alert alert-danger">❌ ' + data.message + '</div>';
                    }
                } catch (e) {
                    resultDiv.innerHTML = '<div class="alert alert-danger">❌ JSON Parse Error: ' + e.message + '<br>Raw response: ' + text.substring(0, 200) + '...</div>';
                }
            })
            .catch(error => {
                resultDiv.innerHTML = '<div class="alert alert-danger">❌ Network Error: ' + error.message + '</div>';
            });
        }
        
        function testDirectAjax() {
            const resultDiv = document.getElementById('directAjaxResult');
            resultDiv.innerHTML = '<div class="spinner-border spinner-border-sm" role="status"></div> Testing...';
            
            // Test direct AJAX call
            const xhr = new XMLHttpRequest();
            xhr.open('POST', 'ajax/add-to-cart.php', true);
            xhr.setRequestHeader('Content-Type', 'application/json');
            
            xhr.onreadystatechange = function() {
                if (xhr.readyState === 4) {
                    if (xhr.status === 200) {
                        try {
                            const data = JSON.parse(xhr.responseText);
                            if (data.success) {
                                resultDiv.innerHTML = '<div class="alert alert-success">✅ Direct AJAX Success: ' + data.message + '</div>';
                            } else {
                                resultDiv.innerHTML = '<div class="alert alert-danger">❌ Direct AJAX Error: ' + data.message + '</div>';
                            }
                        } catch (e) {
                            resultDiv.innerHTML = '<div class="alert alert-danger">❌ Direct AJAX Parse Error: ' + e.message + '<br>Raw response: ' + xhr.responseText.substring(0, 200) + '...</div>';
                        }
                    } else {
                        resultDiv.innerHTML = '<div class="alert alert-danger">❌ Direct AJAX HTTP Error: ' + xhr.status + '</div>';
                    }
                }
            };
            
            xhr.send(JSON.stringify({
                product_id: 1,
                quantity: 1
            }));
        }
    </script>
</body>
</html>
