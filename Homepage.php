<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>SeavLinh Shop Bread - Premium Bakery</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://cdnjs.cloudflare.com/ajax/libs/lucide/0.263.1/lucide.min.css" rel="stylesheet">
  <script src="https://unpkg.com/lucide@latest/dist/umd/lucide.js"></script>
</head>
<body class="min-h-screen bg-gradient-to-br from-amber-50 to-orange-100">
  <!-- Header -->
  <header class="relative overflow-hidden">
      <div class="bg-cover bg-center h-64 flex flex-col items-center justify-center relative"
           style="background-image: linear-gradient(rgba(0,0,0,0.4), rgba(0,0,0,0.4)), url('https://edube.org/uploads/media/default/0001/04/products_image.jpg');">
          
          <div class="absolute inset-0 bg-gradient-to-r from-amber-900/20 to-orange-900/20"></div>

          <div class="w-full flex justify-between items-center px-6 lg:px-10 py-4 relative z-10">
              <div class="flex items-center space-x-4">
                  <div class="relative">
                      <img src="https://image.similarpng.com/file/similarpng/original-picture/2020/11/Coffee-logo-design-on-transparent-background-PNG.png"
                           alt="SeavLinh Logo"
                           class="w-16 h-16 lg:w-20 lg:h-20 rounded-full border-4 border-white shadow-lg hover:scale-110 transition-transform duration-300">
                      <div class="absolute -bottom-1 -right-1 w-6 h-6 bg-amber-400 rounded-full border-2 border-white"></div>
                  </div>
                  <div>
                      <h2 class="text-xl lg:text-2xl font-bold text-white drop-shadow-lg">SeavLinh2026</h2>
                      <p class="text-amber-200 text-sm font-medium">Premium Bakery</p>
                  </div>
              </div>

              <nav class="hidden md:flex space-x-8">
                  <?php
                  $nav_items = [
                      'Home' => 'index.php',
                      'About' => 'about.php', 
                      'Projects' => 'proj.php',
                      'Contact' => 'contact.php'
                  ];
                  
                  foreach($nav_items as $name => $link): ?>
                      <a href="<?php echo $link; ?>" 
                         class="text-white hover:text-amber-300 transition-all duration-300 font-semibold text-lg relative group">
                          <?php echo $name; ?>
                          <span class="absolute -bottom-1 left-0 w-0 h-0.5 bg-amber-300 transition-all duration-300 group-hover:w-full"></span>
                      </a>
                  <?php endforeach; ?>
              </nav>
          </div>

          <div class="text-center relative z-10 mt-4">
              <h1 class="text-4xl lg:text-6xl font-bold text-white drop-shadow-2xl mb-2">SeavLinh Shop Bread</h1>
              <p class="text-amber-200 text-lg lg:text-xl font-medium">Freshly Baked Daily with Love</p>
          </div>
      </div>
  </header>

  <!-- Order History Button Section -->
  <section class="py-8 px-4 lg:px-8">
      <div class="max-w-7xl mx-auto text-center">
          <div class="bg-white rounded-2xl shadow-xl p-8 border border-gray-100 mb-8">
              <div class="flex flex-col md:flex-row items-center justify-between gap-6">
                  <div class="text-left">
                      <h3 class="text-2xl font-bold text-gray-800 mb-2">
                          <i data-lucide="history" class="w-6 h-6 inline mr-2 text-amber-600"></i>
                          Track Your Orders
                      </h3>
                      <p class="text-gray-600">View your complete order history and track your favorite purchases</p>
                  </div>
                  <a href="view_history_order.php" 
                     class="group bg-gradient-to-r from-amber-500 to-orange-500 hover:from-amber-600 hover:to-orange-600 text-white font-semibold px-8 py-4 rounded-xl transition-all duration-300 transform hover:scale-105 shadow-lg hover:shadow-xl flex items-center space-x-3">
                      <i data-lucide="clock" class="w-5 h-5"></i>
                      <span>View Order History</span>
                      <i data-lucide="arrow-right" class="w-4 h-4 group-hover:translate-x-1 transition-transform"></i>
                  </a>
              </div>
          </div>
      </div>
  </section>

  <!-- Main Section -->
  <main class="py-16 px-4 lg:px-8">
      <div class="max-w-7xl mx-auto">
          <div class="text-center mb-12">
              <h2 class="text-3xl lg:text-4xl font-bold text-gray-800 mb-4">Our Delicious Categories</h2>
             
          </div>

          <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
              <?php
              $categories = [
                  [
                      'name' => 'Order Bread',
                      'link' => 'bread.php',
                      'image' => 'https://images.squarespace-cdn.com/content/v1/5da3c95574c72c273ebc24c6/cb91a63a-e233-4ddf-85e9-b5858733419e/20231005-Bread-SHop2207.jpg',
                      'alt' => 'Fresh Artisan Bread',
                      'description' => 'Fresh artisan bread baked daily with premium ingredients',
                      'icon' => 'bread-slice'
                  ],
                  [
                      'name' => 'Order Coffee',
                      'link' => 'coffee.php',
                      'image' => 'https://img.pikbest.com/templates/20250228/psd-menu-coffee-shop-or-restaurant-template_11564229.jpg!w700wp',
                      'alt' => 'Premium Coffee Selection',
                      'description' => 'Premium coffee blends and specialty drinks crafted by experts',
                      'icon' => 'coffee'
                  ],
                  [
                      'name' => 'Order Cake',
                      'link' => 'cake.php',
                      'image' => 'https://img.pikbest.com/templates/20210514/bg/7b3155ec1a303e5b23f21a086d9591cf_4194.png!sw800',
                      'alt' => 'Delicious Custom Cakes',
                      'description' => 'Custom cakes and desserts perfect for any celebration',
                      'icon' => 'cake'
                  ]
              ];

              foreach($categories as $category): ?>
                  <a href="<?php echo $category['link']; ?>" class="group">
                      <div class="bg-white rounded-2xl shadow-xl overflow-hidden border border-gray-100 transform hover:scale-105 hover:shadow-2xl transition-all duration-500 hover:-translate-y-2">
                          <div class="relative overflow-hidden">
                              <img src="<?php echo $category['image']; ?>"
                                   alt="<?php echo $category['alt']; ?>"
                                   class="w-full h-64 object-cover group-hover:scale-110 transition-transform duration-700">
                              <div class="absolute inset-0 bg-gradient-to-t from-black/20 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                              <div class="absolute top-4 right-4 bg-amber-500 text-white p-2 rounded-full shadow-lg">
                                  <i data-lucide="<?php echo $category['icon']; ?>" class="w-5 h-5"></i>
                              </div>
                          </div>
                          <div class="p-6">
                              <h3 class="text-2xl font-bold text-gray-800 mb-2 group-hover:text-amber-600 transition-colors">
                                  <?php echo $category['name']; ?>
                              </h3>
                              <p class="text-gray-600 mb-4"><?php echo $category['description']; ?></p>
                              <div class="flex items-center text-amber-600 font-semibold">
                                  <span>Explore <?php echo str_replace('Order ', '', $category['name']); ?></span>
                                  <svg class="w-4 h-4 ml-2 group-hover:translate-x-2 transition-transform"
                                       fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                  </svg>
                              </div>
                          </div>
                      </div>
                  </a>
              <?php endforeach; ?>
          </div>
      </div>
  </main>

  <!-- Features Section -->
  <section class="py-16 bg-white">
      <div class="max-w-7xl mx-auto px-4 lg:px-8">
          <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
              <?php
              $features = [
                  [
                      'icon' => 'clock',
                      'title' => 'Fresh Daily',
                      'description' => 'All our products are baked fresh every morning'
                  ],
                  [
                      'icon' => 'heart',
                      'title' => 'Made with Love',
                      'description' => 'Every item is crafted with care and attention to detail'
                  ],
                  [
                      'icon' => 'check-circle',
                      'title' => 'Quality Guaranteed',
                      'description' => 'Premium ingredients and traditional recipes'
                  ]
              ];

              foreach($features as $feature): ?>
                  <div class="text-center">
                      <div class="w-16 h-16 bg-amber-100 rounded-full flex items-center justify-center mx-auto mb-4">
                          <i data-lucide="<?php echo $feature['icon']; ?>" class="w-8 h-8 text-amber-600"></i>
                      </div>
                      <h3 class="text-xl font-bold text-gray-800 mb-2"><?php echo $feature['title']; ?></h3>
                      <p class="text-gray-600"><?php echo $feature['description']; ?></p>
                  </div>
              <?php endforeach; ?>
          </div>
      </div>
  </section>

  <!-- Footer -->
  <footer class="bg-gradient-to-r from-gray-800 to-gray-900 text-white">
      <div class="max-w-7xl mx-auto px-4 lg:px-8 py-12">
          <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
              <div>
                  <div class="flex items-center space-x-3 mb-4">
                      <img src="https://image.similarpng.com/file/similarpng/original-picture/2020/11/Coffee-logo-design-on-transparent-background-PNG.png"
                           alt="Logo" class="w-12 h-12 rounded-full">
                      <h3 class="text-xl font-bold">SeavLinh2026</h3>
                  </div>
                  <p class="text-gray-300">
                      Your neighborhood bakery serving fresh bread, premium coffee, and delicious cakes since 2026.
                  </p>
              </div>
              <div>
                  <h4 class="text-lg font-semibold mb-4">Quick Links</h4>
                  <ul class="space-y-2">
                      <?php foreach($nav_items as $name => $link): ?>
                          <li>
                              <a href="<?php echo $link; ?>" class="text-gray-300 hover:text-amber-400 transition">
                                  <?php echo $name; ?>
                              </a>
                          </li>
                      <?php endforeach; ?>
                      <li>
                          <a href="view_history_order.php" class="text-gray-300 hover:text-amber-400 transition">
                              Order History
                          </a>
                      </li>
                  </ul>
              </div>
              <div>
                  <h4 class="text-lg font-semibold mb-4">Contact Info</h4>
                  <div class="space-y-2 text-gray-300">
                      <p><i data-lucide="map-pin" class="w-4 h-4 inline mr-2"></i>123 Bakery Street</p>
                      <p><i data-lucide="phone" class="w-4 h-4 inline mr-2"></i>(555) 123-4567</p>
                      <p><i data-lucide="mail" class="w-4 h-4 inline mr-2"></i>info@seavlinh2026.com</p>
                  </div>
              </div>
          </div>
          <div class="border-t border-gray-700 mt-8 pt-8 text-center">
              <p class="text-gray-300">© <?php echo date('Y'); ?> SeavLinh2026. All rights reserved.</p>
          </div>
      </div>
  </footer>

  <script>
      // Initialize Lucide icons
      lucide.createIcons();
      
      // Add smooth scrolling for anchor links
      document.querySelectorAll('a[href^="#"]').forEach(anchor => {
          anchor.addEventListener('click', function (e) {
              e.preventDefault();
              document.querySelector(this.getAttribute('href')).scrollIntoView({
                  behavior: 'smooth'
              });
          });
      });
  </script>
</body>
</html>
