<?php
include("../db/connection.php");

// get current page name
$current_page = basename($_SERVER['PHP_SELF']);
?>

<link rel="stylesheet" href="admin-style.css">

<aside class="main-sidebar elevation-4 custom-sidebar">
  <!-- Brand Logo -->
  <a href="dashboard.php" class="brand-link custom-brand">
    <img src="dist/img/AdminLTELogo.png" alt="Admin Logo" class="brand-image img-circle elevation-3" style="opacity:.9">
    <span class="brand-text">ADMIN</span>
  </a>

  <!-- Sidebar -->
  <div class="sidebar">
    <nav class="mt-2">
      <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">

        <!-- Dashboard -->
        <li class="nav-item">
          <a href="dashboard.php" class="nav-link <?= ($current_page == 'dashboard.php') ? 'active' : '' ?>">
            <i class="nav-icon fas fa-tachometer-alt"></i>
            <p>Dashboard</p>
          </a>
        </li>

        <li class="nav-header custom-header">CONTENT</li>

        <!-- USERS -->
        <li class="nav-item <?= in_array($current_page, ['all-admins.php','all-site-users.php']) ? 'menu-open' : '' ?>">
          <a href="#" class="nav-link <?= in_array($current_page, ['all-admins.php','all-site-users.php']) ? 'active' : '' ?>">
            <i class="nav-icon fas fa-users"></i>
            <p>Users<i class="right fas fa-angle-left"></i></p>
          </a>
          <ul class="nav nav-treeview">
            <li class="nav-item">
              <a href="all-admins.php" class="nav-link <?= ($current_page == 'all-admins.php') ? 'active' : '' ?>">
                <i class="fas fa-user-shield nav-icon"></i>
                <p>Admins</p>
              </a>
            </li>
            <li class="nav-item">
              <a href="all-site-users.php" class="nav-link <?= ($current_page == 'all-site-users.php') ? 'active' : '' ?>">
                <i class="fas fa-user nav-icon"></i>
                <p>Site Users</p>
              </a>
            </li>
          </ul>
        </li>

        <!-- PRODUCTS -->
        <li class="nav-item <?= in_array($current_page, ['all-products.php','add-products.php']) ? 'menu-open' : '' ?>">
          <a href="#" class="nav-link <?= in_array($current_page, ['all-products.php','add-products.php']) ? 'active' : '' ?>">
            <i class="nav-icon fas fa-box-open"></i>
            <p>Products<i class="right fas fa-angle-left"></i></p>
          </a>
          <ul class="nav nav-treeview">
            <li class="nav-item">
              <a href="all-products.php" class="nav-link <?= ($current_page == 'all-products.php') ? 'active' : '' ?>">
                <i class="fas fa-list nav-icon"></i>
                <p>All Products</p>
              </a>
            </li>
            <li class="nav-item">
              <a href="add-products.php" class="nav-link <?= ($current_page == 'add-products.php') ? 'active' : '' ?>">
                <i class="fas fa-plus-circle nav-icon"></i>
                <p>Add Product</p>
              </a>
            </li>
          </ul>
        </li>

        <!-- CATEGORIES -->
        <li class="nav-item <?= in_array($current_page, ['all-categories.php','add-categories.php']) ? 'menu-open' : '' ?>">
          <a href="#" class="nav-link <?= in_array($current_page, ['all-categories.php','add-categories.php']) ? 'active' : '' ?>">
            <i class="nav-icon fas fa-tags"></i>
            <p>Categories<i class="right fas fa-angle-left"></i></p>
          </a>
          <ul class="nav nav-treeview">
            <li class="nav-item">
              <a href="all-categories.php" class="nav-link <?= ($current_page == 'all-categories.php') ? 'active' : '' ?>">
                <i class="fas fa-list-alt nav-icon"></i>
                <p>All Categories</p>
              </a>
            </li>
            <li class="nav-item">
              <a href="add-categories.php" class="nav-link <?= ($current_page == 'add-categories.php') ? 'active' : '' ?>">
                <i class="fas fa-plus-square nav-icon"></i>
                <p>Add Category</p>
              </a>
            </li>
          </ul>
        </li>

        <!-- ORDERS -->
        <li class="nav-item <?= (strpos($current_page, 'orders.php') !== false) ? 'menu-open' : '' ?>">
          <a href="#" class="nav-link <?= (strpos($current_page, 'orders.php') !== false) ? 'active' : '' ?>">
            <i class="fas fa-shopping-cart nav-icon"></i>
            <p>Orders<i class="right fas fa-angle-left"></i></p>
          </a>
          <ul class="nav nav-treeview">
            <li class="nav-item"><a href="orders.php" class="nav-link <?= ($current_page == 'orders.php') ? 'active' : '' ?>"><i class="far fa-circle nav-icon"></i><p>All Orders</p></a></li>
            <li class="nav-item"><a href="orders.php?status=pending" class="nav-link <?= ($_SERVER['QUERY_STRING']=='status=pending') ? 'active' : '' ?>"><i class="far fa-circle nav-icon"></i><p>Pending</p></a></li>
            <li class="nav-item"><a href="orders.php?status=completed" class="nav-link <?= ($_SERVER['QUERY_STRING']=='status=completed') ? 'active' : '' ?>"><i class="far fa-circle nav-icon"></i><p>Completed</p></a></li>
            <li class="nav-item"><a href="orders.php?status=cancelled" class="nav-link <?= ($_SERVER['QUERY_STRING']=='status=cancelled') ? 'active' : '' ?>"><i class="far fa-circle nav-icon"></i><p>Cancelled</p></a></li>
            <li class="nav-item"><a href="orders.php?status=failed" class="nav-link <?= ($_SERVER['QUERY_STRING']=='status=failed') ? 'active' : '' ?>"><i class="far fa-circle nav-icon"></i><p>Failed</p></a></li>
          </ul>
        </li>

        <!-- HOME SETTINGS -->
        <li class="nav-header custom-header">HOME SETTINGS</li>
        <li class="nav-item <?= in_array($current_page, ['all-sliders.php','add-slider.php','all-banners.php']) ? 'menu-open' : '' ?>">
          <a href="#" class="nav-link <?= in_array($current_page, ['all-sliders.php','add-slider.php','all-banners.php']) ? 'active' : '' ?>">
            <i class="nav-icon fas fa-home"></i>
            <p>Home Page<i class="right fas fa-angle-left"></i></p>
          </a>
          <ul class="nav nav-treeview">
            <!-- Sliders -->
            <li class="nav-item <?= in_array($current_page, ['all-sliders.php','add-slider.php']) ? 'menu-open' : '' ?>">
              <a href="#" class="nav-link ">
                <i class="nav-icon fas fa-sliders-h"></i>
                <p>Slider<i class="right fas fa-angle-left"></i></p>
              </a>
              <ul class="nav nav-treeview">
                <li class="nav-item"><a href="all-sliders.php" class="nav-link <?= ($current_page == 'all-sliders.php') ? 'active' : '' ?>"><i class="far fa-circle nav-icon"></i><p>All Sliders</p></a></li>
                <li class="nav-item"><a href="add-slider.php" class="nav-link <?= ($current_page == 'add-slider.php') ? 'active' : '' ?>"><i class="far fa-plus-square nav-icon"></i><p>Add Slider</p></a></li>
              </ul>
            </li>
            <!-- Banner -->
            <li class="nav-item <?= ($current_page == 'all-banners.php') ? 'menu-open' : '' ?>">
              <a href="#" class="nav-link ">
                <i class="nav-icon fas fa-th-large"></i>
                <p>Banner<i class="right fas fa-angle-left"></i></p>
              </a>
              <ul class="nav nav-treeview">
                <li class="nav-item"><a href="all-banners.php" class="nav-link <?= ($current_page == 'all-banners.php') ? 'active' : '' ?>"><i class="far fa-circle nav-icon"></i><p>All Banners</p></a></li>
              </ul>
            </li>
          </ul>
        </li>

        <!-- SYSTEM -->
        <li class="nav-header custom-header">SYSTEM</li>
        <li class="nav-item"><a href="all-subscribers.php" class="nav-link <?= ($current_page == 'all-subscribers.php') ? 'active' : '' ?>"><i class="nav-icon fas fa-envelope-open-text"></i><p>Newsletter Subscribers</p></a></li>
        <li class="nav-item"><a href="all-contact-messages.php" class="nav-link <?= ($current_page == 'all-contact-messages.php') ? 'active' : '' ?>"><i class="nav-icon fas fa-envelope"></i><p>Contact Messages</p></a></li>
        <li class="nav-item"><a href="site_settings.php" class="nav-link <?= ($current_page == 'site_settings.php') ? 'active' : '' ?>"><i class="nav-icon fas fa-cogs"></i><p>Site Settings</p></a></li>

        <!-- MULTI LEVEL EXAMPLE (UNTOUCHED)
        <li class="nav-header custom-header">MULTI LEVEL EXAMPLE</li>
        <li class="nav-item"><a href="#" class="nav-link"><i class="fas fa-circle nav-icon"></i><p>Level 1</p></a></li>
        <li class="nav-item">
          <a href="#" class="nav-link"><i class="nav-icon fas fa-circle"></i><p>Level 1<i class="right fas fa-angle-left"></i></p></a>
          <ul class="nav nav-treeview">
            <li class="nav-item"><a href="#" class="nav-link"><i class="far fa-circle nav-icon"></i><p>Level 2</p></a></li>
            <li class="nav-item">
              <a href="#" class="nav-link"><i class="far fa-circle nav-icon"></i><p>Level 2<i class="right fas fa-angle-left"></i></p></a>
              <ul class="nav nav-treeview">
                <li class="nav-item"><a href="#" class="nav-link"><i class="far fa-dot-circle nav-icon"></i><p>Level 3</p></a></li>
                <li class="nav-item"><a href="#" class="nav-link"><i class="far fa-dot-circle nav-icon"></i><p>Level 3</p></a></li>
                <li class="nav-item"><a href="#" class="nav-link"><i class="far fa-dot-circle nav-icon"></i><p>Level 3</p></a></li>
              </ul>
            </li>
            <li class="nav-item"><a href="#" class="nav-link"><i class="far fa-circle nav-icon"></i><p>Level 2</p></a></li>
          </ul>
        </li>
        <li class="nav-item"><a href="#" class="nav-link"><i class="fas fa-circle nav-icon"></i><p>Level 1</p></a></li> -->

      </ul>
    </nav>
  </div>
</aside>
