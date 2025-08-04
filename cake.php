<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Order Cake - SeavLinh Shop</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/lucide/0.263.1/lucide.min.css" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest/dist/umd/lucide.js"></script>
    <style>
        .tab-active {
            color: #2563EB;
            font-weight: 600;
            border-bottom: 3px solid #2563EB;
        }
        #checkoutTabs a {
            background-color: transparent !important;
        }
    </style>
</head>
<body class="min-h-screen bg-gradient-to-br from-amber-50 to-orange-100">
    <!-- Header -->
    <header class="fixed top-0 left-0 w-full z-40 bg-gradient-to-r from-amber-900/90 to-orange-900/90 backdrop-blur-sm shadow-xl">
        <div class="bg-cover bg-center h-32 flex items-center justify-between px-6 lg:px-10 relative"
             style="background-image: linear-gradient(rgba(0,0,0,0.4), rgba(0,0,0,0.4)), url('https://edube.org/uploads/media/default/0001/04/products_image.jpg');">
            
            <div class="flex items-center space-x-4">
                <div class="relative">
                    <img src="https://image.similarpng.com/file/similarpng/original-picture/2020/11/Coffee-logo-design-on-transparent-background-PNG.png"
                         alt="SeavLinh Logo"
                         class="w-12 h-12 lg:w-16 lg:h-16 rounded-full border-4 border-white shadow-lg hover:scale-110 transition-transform duration-300">
                    <div class="absolute -bottom-1 -right-1 w-4 h-4 bg-amber-400 rounded-full border-2 border-white"></div>
                </div>
                <div>
                    <h2 class="text-lg lg:text-xl font-bold text-white drop-shadow-lg">SeavLinh2026</h2>
                    <p class="text-amber-200 text-xs font-medium">Premium Bakery</p>
                </div>
            </div>

            <h1 class="text-2xl lg:text-4xl font-bold text-white drop-shadow-2xl">Order Cake</h1>

            <nav class="hidden md:flex space-x-6">
                <a href="bread.php" class="text-white hover:text-amber-300 transition-all duration-300 font-semibold relative group">
                    <i data-lucide="bread-slice" class="w-5 h-5 inline mr-2"></i>Bread
                    <span class="absolute -bottom-1 left-0 w-0 h-0.5 bg-amber-300 transition-all duration-300 group-hover:w-full"></span>
                </a>
                <a href="cake.php" class="text-white hover:text-amber-300 transition-all duration-300 font-semibold relative group">
                    <i data-lucide="cake" class="w-5 h-5 inline mr-2"></i>Cake
                    <span class="absolute -bottom-1 left-0 w-full h-0.5 bg-amber-300"></span>
                </a>
                <a href="coffee.php" class="text-white hover:text-amber-300 transition-all duration-300 font-semibold relative group">
                    <i data-lucide="coffee" class="w-5 h-5 inline mr-2"></i>Coffee
                    <span class="absolute -bottom-1 left-0 w-0 h-0.5 bg-amber-300 transition-all duration-300 group-hover:w-full"></span>
                </a>
            </nav>
        </div>
    </header>

    <!-- Main Section -->
    <main class="pt-40 px-4 lg:px-8 pb-20">
        <div class="max-w-7xl mx-auto">
            <div class="text-center mb-12">
                <h2 class="text-3xl lg:text-4xl font-bold text-gray-800 mb-4">Delicious Custom Cakes</h2>
                <p class="text-gray-600 text-lg max-w-2xl mx-auto">
                    Celebrate every special moment with our handcrafted cakes, made with love and premium ingredients
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-8">
                <?php
                $products = [
                    ["code" => "CA001", "name" => "Chocolate Truffle Cake", "price" => 20, "img" => "https://tfcakes.in/images/products/230201_031323_666_454.jpg"],
                    ["code" => "CA002", "name" => "Creamy Vanilla Fruit Cake", "price" => 25, "img" => "https://assets.giftalove.com/resources/common/giftimages/productimage2/creamy-vanilla-fruit-cake.jpg"],
                    ["code" => "CA003", "name" => "Fruit Overload Cake", "price" => 30, "img" => "https://www.fnp.com/images/pr/x/v20241007112036/fruit-overload-cake-1-kg_1.jpg"],
                    ["code" => "CA004", "name" => "Fully Loaded Chocolate Truffle", "price" => 27, "img" => "https://zukachocolates.com/wp-content/uploads/2021/03/FULLY-LOADED-CHOCOLATE-TRUFFLE-CAKE-1.jpg"],
                    ["code" => "CA005", "name" => "Chocolate Cake Special", "price" => 19, "img" => "https://www.ambalacakes.com/data/cache/images/cakes/special-occasions/womens-day/chocolates-cakes-440x440.webp"],
                    ["code" => "CA006", "name" => "Birthday Chocolate Dripping Cake", "price" => 50, "img" => "https://cruff.in/cdn/shop/files/Birthday_Chocolate_Dripping_cake_7c3eb254-138b-4561-bf0a-909e101442b2.jpg?crop=center&height=375&v=1731564763&width=375"],
                    ["code" => "CA007", "name" => "Fancy Birthday Cake", "price" => 35, "img" => "https://medcakes.co.uk/wp-content/uploads/2021/06/BC-36.jpg"],
                    ["code" => "CA008", "name" => "Elegant Cake", "price" => 32, "img" => "https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcR7x6786VLvfSL2E7XqCKdbO6W844Acv2y5aA&s"],
                    ["code" => "CA009", "name" => "Vegan Raspberry Lemon Cake", "price" => 20, "img" => "https://d1b8m1fazs6o9v.cloudfront.net/eyJidWNrZXQiOiJwcm9kLWZlcmd1c29ucGxhcnJlLWFzc2V0cyIsImtleSI6ImNhdGFsb2cvcHJvZHVjdC92L2UvdmVnYW5fcmFpbmJvd19zcHJpbmtsZXNfZGVjdmVnNi5qcGciLCJlZGl0cyI6eyJyZXNpemUiOnsid2lkdGgiOjUwMCwiaGVpZ2h0Ijo1MDAsImZpdCI6ImNvbnRhaW4iLCJiYWNrZ3JvdW5kIjp7InIiOjI1NSwiZyI6MjU1LCJiIjoyNTUsImFscGhhIjoxfX19fQ==?signature=5fb2cc437a0276c85b7d786be8c3fe612f4dbc0b32435ac7337b8cba7826771a"],
                    ["code" => "CA010", "name" => "Heart Shaped Cake", "price" => 22, "img" => "https://www.rainbownourishments.com/wp-content/uploads/2024/02/heart-shaped-cake-decorating-tutorial-vegan-raspberry-lemon-1.jpg"],
                    ["code" => "CA011", "name" => "Love It Cake", "price" => 23, "img" => "https://www.loveitcakes.com.au/cdn/shop/files/P1010318.jpg?v=1708397384&width=1946"],
                    ["code" => "CA012", "name" => "Pink Shaded Rose Cake", "price" => 15, "img" => "https://i0.wp.com/ovenfresh.in/wp-content/uploads/2023/02/Pink-Shaded-Cake-With-Assorted-Fresh-Roses-1kg-1.jpg?fit=3456%2C3456&ssl=1"]
                ];

                foreach ($products as $p) {
                ?>
                    <div class="group">
                        <div class="bg-white rounded-2xl shadow-xl overflow-hidden border border-gray-100 transform hover:scale-105 hover:shadow-2xl transition-all duration-500 hover:-translate-y-2">
                            <div class="relative overflow-hidden">
                                <img class="w-full h-56 object-cover group-hover:scale-110 transition-transform duration-700" 
                                     src="<?= $p['img'] ?>" 
                                     alt="<?= htmlspecialchars($p['name']) ?>" />
                                <div class="absolute inset-0 bg-gradient-to-t from-black/20 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                                <div class="absolute top-4 right-4 bg-amber-500 text-white p-2 rounded-full shadow-lg">
                                    <i data-lucide="cake" class="w-5 h-5"></i>
                                </div>
                            </div>
                            <div class="p-6">
                                <h3 class="text-xl font-bold text-gray-800 mb-2 group-hover:text-amber-600 transition-colors">
                                    <?= htmlspecialchars($p['name']) ?>
                                </h3>
                                <p class="text-2xl font-bold text-green-600 mb-4">$<?= number_format($p['price'], 2) ?></p>
                                
                                <div class="flex justify-center items-center mb-4 space-x-3">
                                    <button class="w-10 h-10 bg-amber-500 hover:bg-amber-600 rounded-full text-white font-bold flex items-center justify-center transition-colors" 
                                            onclick="decreaseQty(this)">
                                        <i data-lucide="minus" class="w-4 h-4"></i>
                                    </button>
                                    <input type="text" value="0" readonly 
                                           class="qty w-16 h-10 text-center border-2 border-gray-300 rounded-lg font-semibold text-lg">
                                    <button class="w-10 h-10 bg-amber-500 hover:bg-amber-600 rounded-full text-white font-bold flex items-center justify-center transition-colors" 
                                            onclick="increaseQty(this)">
                                        <i data-lucide="plus" class="w-4 h-4"></i>
                                    </button>
                                </div>
                                
                                <button class="w-full bg-gradient-to-r from-green-500 to-green-600 hover:from-green-600 hover:to-green-700 text-white font-semibold py-3 rounded-lg transition-all duration-300 transform hover:scale-105 shadow-lg"
                                        onclick="addToCart('<?= $p['code'] ?>','<?= addslashes(htmlspecialchars($p['name'])) ?>',<?= $p['price'] ?>, this)">
                                    <i data-lucide="shopping-cart" class="w-4 h-4 inline mr-2"></i>Add to Cart
                                </button>
                            </div>
                        </div>
                    </div>
                <?php } ?>
            </div>
        </div>
    </main>

    <!-- Cart Icon -->
    <div id="cartIcon" class="fixed bottom-6 right-6 w-16 h-16 bg-gradient-to-r from-green-500 to-green-600 rounded-full flex items-center justify-center shadow-2xl cursor-pointer hover:from-green-600 hover:to-green-700 transition-all duration-300 transform hover:scale-110 z-50"
         onclick="toggleCart()">
        <i data-lucide="shopping-cart" class="w-8 h-8 text-white"></i>
        <span id="cartCount" class="absolute -top-2 -right-2 bg-red-500 text-white text-sm px-2 py-1 rounded-full font-bold min-w-[24px] text-center">0</span>
    </div>

    <!-- Cart Overlay -->
    <div id="cartOverlay" class="fixed top-0 right-0 w-0 h-full bg-white shadow-2xl overflow-hidden transition-all duration-300 z-50 border-l border-gray-200">
        <div class="flex justify-between items-center p-6 border-b bg-gradient-to-r from-amber-50 to-orange-50">
            <h2 class="text-2xl font-bold text-gray-800">Your Cart</h2>
            <button onclick="toggleCart()" class="text-gray-500 hover:text-red-500 text-3xl transition-colors">&times;</button>
        </div>
        <div id="cartItems" class="p-6 flex-1 overflow-y-auto"></div>
        <div class="p-6 border-t bg-gray-50">
            <p class="font-bold text-2xl text-gray-800 mb-4">Total: $<span id="cartTotal">0</span></p>
            <button onclick="openCheckout()" class="w-full bg-gradient-to-r from-blue-500 to-blue-600 hover:from-blue-600 hover:to-blue-700 text-white py-3 rounded-lg font-semibold transition-all duration-300 transform hover:scale-105 shadow-lg">
                <i data-lucide="credit-card" class="w-5 h-5 inline mr-2"></i>Checkout
            </button>
        </div>
    </div>

    <!-- Checkout Overlay (Same as bread.php) -->
    <div id="checkoutOverlay" class="fixed top-0 left-0 w-full h-full bg-black bg-opacity-50 flex justify-center items-start z-60 hidden overflow-auto backdrop-blur-sm">
        <div class="bg-white w-full max-w-2xl mx-4 my-8 rounded-2xl shadow-2xl overflow-hidden">
            <div class="bg-gradient-to-r from-amber-500 to-orange-500 p-6 text-white relative">
                <button onclick="closeCheckout()"
                        class="absolute top-4 right-4 text-white hover:text-red-200 text-3xl font-bold transition-colors">&times;</button>
                <h2 class="text-3xl font-bold text-center">Checkout</h2>
                <p class="text-center text-amber-100 mt-2">Complete your order</p>
            </div>

            <div class="p-6">
                <div class="w-full mb-6">
                    <ul class="flex rounded-lg bg-gray-100 p-1" role="list" id="checkoutTabs">
                        <li class="flex-auto">
                            <a href="#" class="block text-center font-medium px-4 py-3 cursor-pointer rounded-md tab-active transition-all"
                               data-tab="oldCustomer" role="tab" aria-selected="true" onclick="switchCheckoutTab(event, 'oldCustomer')">
                                <i data-lucide="user-check" class="w-4 h-4 inline mr-2"></i>Existing Customer
                            </a>
                        </li>
                        <li class="flex-auto">
                            <a href="#" class="block text-center font-medium px-4 py-3 cursor-pointer text-gray-600 hover:text-blue-600 rounded-md transition-all"
                               data-tab="newCustomer" role="tab" aria-selected="false" onclick="switchCheckoutTab(event, 'newCustomer')">
                                <i data-lucide="user-plus" class="w-4 h-4 inline mr-2"></i>New Customer
                            </a>
                        </li>
                    </ul>
                </div>

                <div id="tabContents" class="w-full">
                    <div id="oldCustomer" class="tab-content block space-y-4">
                        <form id="oldCustomerForm" method="POST" action="src/check_customer.php" class="space-y-4">
                            <div>
                                <label class="block font-semibold mb-2 text-gray-700" for="oldCustomerInput">
                                    <i data-lucide="search" class="w-4 h-4 inline mr-2"></i>Email or Phone
                                </label>
                                <input type="text" id="oldCustomerInput" name="emailOrPhone" required
                                       class="w-full bg-white placeholder:text-gray-400 text-gray-800 border-2 border-gray-300 rounded-lg px-4 py-3 transition-all duration-300 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 hover:border-gray-400"
                                       placeholder="Enter Email or Phone" />
                            </div>
                            <button type="submit"
                                    class="w-full bg-gradient-to-r from-blue-500 to-blue-600 hover:from-blue-600 hover:to-blue-700 text-white font-semibold py-3 rounded-lg transition-all duration-300 transform hover:scale-105 shadow-lg">
                                <i data-lucide="search" class="w-4 h-4 inline mr-2"></i>Check Customer
                            </button>
                        </form>
                        <div id="oldCustomerResult" class="mt-4 p-4 rounded-lg"></div>
                    </div>

                    <div id="newCustomer" class="tab-content hidden space-y-4">
                        <form id="newCustomerForm" method="POST" action="src/add_customer.php" class="space-y-4">
                            <div>
                                <label class="block font-semibold mb-2 text-gray-700" for="custName">
                                    <i data-lucide="user" class="w-4 h-4 inline mr-2"></i>Name
                                </label>
                                <input type="text" id="custName" name="CustName" required
                                       class="w-full bg-white placeholder:text-gray-400 text-gray-800 border-2 border-gray-300 rounded-lg px-4 py-3 transition-all duration-300 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 hover:border-gray-400" />
                            </div>
                            <div>
                                <label class="block font-semibold mb-2 text-gray-700" for="custPhone">
                                    <i data-lucide="phone" class="w-4 h-4 inline mr-2"></i>Phone
                                </label>
                                <input type="text" id="custPhone" name="Phone" required
                                       class="w-full bg-white placeholder:text-gray-400 text-gray-800 border-2 border-gray-300 rounded-lg px-4 py-3 transition-all duration-300 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 hover:border-gray-400" />
                            </div>
                            <div>
                                <label class="block font-semibold mb-2 text-gray-700" for="custEmail">
                                    <i data-lucide="mail" class="w-4 h-4 inline mr-2"></i>Email
                                </label>
                                <input type="email" id="custEmail" name="Email" required
                                       class="w-full bg-white placeholder:text-gray-400 text-gray-800 border-2 border-gray-300 rounded-lg px-4 py-3 transition-all duration-300 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 hover:border-gray-400" />
                            </div>
                            <div>
                                <label class="block font-semibold mb-2 text-gray-700" for="custAddress">
                                    <i data-lucide="map-pin" class="w-4 h-4 inline mr-2"></i>Address
                                </label>
                                <textarea id="custAddress" name="Address" required rows="3"
                                          class="w-full bg-white placeholder:text-gray-400 text-gray-800 border-2 border-gray-300 rounded-lg px-4 py-3 transition-all duration-300 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 hover:border-gray-400 resize-none"></textarea>
                            </div>
                            <button type="submit"
                                    class="w-full bg-gradient-to-r from-green-500 to-green-600 hover:from-green-600 hover:to-green-700 text-white font-semibold py-3 rounded-lg transition-all duration-300 transform hover:scale-105 shadow-lg">
                                <i data-lucide="user-plus" class="w-4 h-4 inline mr-2"></i>Add Customer
                            </button>
                        </form>
                        <div id="newCustomerResult" class="mt-4 p-4 rounded-lg"></div>
                    </div>
                </div>

                <div class="mt-8 pt-6 border-t">
                    <button id="finalizeCheckoutBtn" class="w-full bg-gradient-to-r from-indigo-500 to-purple-600 hover:from-indigo-600 hover:to-purple-700 text-white font-semibold py-4 rounded-lg transition-all duration-300 transform hover:scale-105 shadow-lg text-lg">
                        <i data-lucide="receipt" class="w-5 h-5 inline mr-2"></i>Finalize Checkout & View Invoice
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Initialize Lucide icons
        lucide.createIcons();

        // Tab switching logic
        function switchCheckoutTab(event, tabName) {
            event.preventDefault();
            
            // Remove active class from all tabs
            document.querySelectorAll('#checkoutTabs a').forEach(tab => {
                tab.classList.remove('tab-active');
                tab.classList.add('text-gray-600', 'hover:text-blue-600');
            });
            
            // Add active class to clicked tab
            event.target.classList.add('tab-active');
            event.target.classList.remove('text-gray-600', 'hover:text-blue-600');
            
            // Hide all tab contents
            document.querySelectorAll('.tab-content').forEach(content => {
                content.classList.add('hidden');
                content.classList.remove('block');
            });
            
            // Show selected tab content
            document.getElementById(tabName).classList.remove('hidden');
            document.getElementById(tabName).classList.add('block');
        }

        // Cart stored in localStorage key 'cart'
        let cart = JSON.parse(localStorage.getItem('cart')) || [];
        let currentCustomer = null;

        // Save cart to localStorage
        function saveCart() {
            localStorage.setItem('cart', JSON.stringify(cart));
        }

        // Update cart UI: count badge and overlay items
        function updateCartUI() {
            const count = cart.reduce((sum, item) => sum + item.qty, 0);
            document.getElementById('cartCount').innerText = count;
            
            let cartItems = document.getElementById('cartItems');
            cartItems.innerHTML = '';
            let total = 0;
            
            if (cart.length === 0) {
                cartItems.innerHTML = '<div class="text-center text-gray-500 py-8"><i data-lucide="shopping-cart" class="w-12 h-12 mx-auto mb-4 text-gray-300"></i><p>Your cart is empty</p></div>';
            } else {
                cart.forEach(item => {
                    let subtotal = item.price * item.qty;
                    total += subtotal;
                    cartItems.innerHTML += `
                        <div class="flex justify-between items-center mb-4 p-4 bg-gray-50 rounded-lg">
                            <div class="flex-1">
                                <p class="font-semibold text-gray-800">${item.name}</p>
                                <p class="text-sm text-gray-600">Qty: ${item.qty} × $${item.price.toFixed(2)}</p>
                            </div>
                            <p class="font-bold text-lg text-green-600">$${subtotal.toFixed(2)}</p>
                        </div>`;
                });
            }
            
            document.getElementById('cartTotal').innerText = total.toFixed(2);
            saveCart();
            
            // Reinitialize icons after updating cart
            lucide.createIcons();
        }

        // Add product to cart and update
        function addToCart(code, name, price, btn) {
            let qty = parseInt(btn.parentElement.querySelector('.qty').value);
            if (qty > 0) {
                let existing = cart.find(item => item.code === code);
                if (existing) {
                    existing.qty += qty;
                } else {
                    cart.push({ code, name, price, qty });
                }
                updateCartUI();
                btn.parentElement.querySelector('.qty').value = 0; // reset qty input
                
                // Show success feedback
                btn.innerHTML = '<i data-lucide="check" class="w-4 h-4 inline mr-2"></i>Added!';
                btn.classList.add('from-green-600', 'to-green-700');
                setTimeout(() => {
                    btn.innerHTML = '<i data-lucide="shopping-cart" class="w-4 h-4 inline mr-2"></i>Add to Cart';
                    btn.classList.remove('from-green-600', 'to-green-700');
                    lucide.createIcons();
                }, 1000);
            }
        }

        // Qty controls
        function increaseQty(btn) {
            let input = btn.parentElement.querySelector('.qty');
            input.value = parseInt(input.value) + 1;
        }

        function decreaseQty(btn) {
            let input = btn.parentElement.querySelector('.qty');
            if (parseInt(input.value) > 0) {
                input.value = parseInt(input.value) - 1;
            }
        }

        // Cart overlay toggle
        function toggleCart() {
            let overlay = document.getElementById('cartOverlay');
            if (overlay.style.width === '400px') {
                overlay.style.width = '0';
            } else {
                overlay.style.width = '400px';
                updateCartUI();
            }
        }

        // Open checkout overlay & hide cart
        function openCheckout() {
            document.getElementById('cartOverlay').style.width = '0';
            document.getElementById('checkoutOverlay').classList.remove('hidden');
            switchCheckoutTab(new Event('click'), 'oldCustomer');
        }

        // Close checkout overlay
        function closeCheckout() {
            document.getElementById('checkoutOverlay').classList.add('hidden');
        }

        // On page load, update cart UI from localStorage
        document.addEventListener('DOMContentLoaded', () => {
            updateCartUI();

            // Old customer form submit
            const oldForm = document.getElementById('oldCustomerForm');
            const oldResult = document.getElementById('oldCustomerResult');
            
            oldForm.addEventListener('submit', async (e) => {
                e.preventDefault();
                oldResult.textContent = 'Checking...';
                oldResult.className = 'mt-4 p-4 rounded-lg bg-blue-50 text-blue-600 font-semibold';
                
                const formData = new FormData(oldForm);
                try {
                    const res = await fetch('src/check_customer.php', { method: 'POST', body: formData });
                    const data = await res.json();
                    
                    if (data.error) {
                        oldResult.textContent = data.error;
                        oldResult.className = 'mt-4 p-4 rounded-lg bg-red-50 text-red-600 font-semibold';
                        currentCustomer = null;
                    } else if (data.found) {
                        const cust = data.customer;
                        currentCustomer = cust;
                        oldResult.innerHTML = `<strong>Found:</strong> ${cust.CustName}<br><small>Phone: ${cust.Phone} | Email: ${cust.Email}</small>`;
                        oldResult.className = 'mt-4 p-4 rounded-lg bg-green-50 text-green-600 font-semibold';
                    } else {
                        oldResult.textContent = data.message || 'Customer not found.';
                        oldResult.className = 'mt-4 p-4 rounded-lg bg-yellow-50 text-yellow-600 font-semibold';
                        currentCustomer = null;
                    }
                } catch (err) {
                    oldResult.textContent = 'Error checking customer.';
                    oldResult.className = 'mt-4 p-4 rounded-lg bg-red-50 text-red-600 font-semibold';
                    currentCustomer = null;
                }
            });

            // New customer form submit
            const newForm = document.getElementById('newCustomerForm');
            const newResult = document.getElementById('newCustomerResult');
            
            newForm.addEventListener('submit', async (e) => {
                e.preventDefault();
                newResult.textContent = 'Adding customer...';
                newResult.className = 'mt-4 p-4 rounded-lg bg-blue-50 text-blue-600 font-semibold';
                
                const formData = new FormData(newForm);
                try {
                    const res = await fetch('src/add_customer.php', { method: 'POST', body: formData });
                    const data = await res.json();
                    
                    if (data.success) {
                        currentCustomer = {
                            CustName: newForm.CustName.value,
                            Phone: newForm.Phone.value,
                            Email: newForm.Email.value,
                            Address: newForm.Address.value,
                            CustID: data.custID || null,
                        };
                        newResult.textContent = data.message;
                        newResult.className = 'mt-4 p-4 rounded-lg bg-green-50 text-green-600 font-semibold';
                        newForm.reset();
                    } else {
                        currentCustomer = null;
                        newResult.textContent = data.message || 'Failed to add customer.';
                        newResult.className = 'mt-4 p-4 rounded-lg bg-red-50 text-red-600 font-semibold';
                    }
                } catch (err) {
                    currentCustomer = null;
                    newResult.textContent = 'Error adding customer.';
                    newResult.className = 'mt-4 p-4 rounded-lg bg-red-50 text-red-600 font-semibold';
                }
            });

            // Finalize checkout button
            document.getElementById('finalizeCheckoutBtn').addEventListener('click', async () => {
                if (!currentCustomer) {
                    alert('Please check or add a customer first.');
                    return;
                }
                if (cart.length === 0) {
                    alert('Your cart is empty.');
                    return;
                }

                const payload = {
                    customer: currentCustomer,
                    cart: cart
                };

                try {
                    const res = await fetch('src/save_invoice_session.php', {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json' },
                        body: JSON.stringify(payload)
                    });
                    const data = await res.json();
                    
                    if (data.success) {
                        // Clear cart in localStorage on success
                        cart = [];
                        saveCart();
                        // Redirect to Invoice page
                        window.location.href = 'Invoice.php';
                    } else {
                        alert('Failed to save invoice session: ' + (data.error || 'Unknown error'));
                    }
                } catch (err) {
                    alert('Error saving invoice session.');
                }
            });
        });
    </script>
</body>
</html>