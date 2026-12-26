<!-- Sidebar -->
<aside id="sidebar" class="w-64 bg-[#26282e] text-gray-300 flex-shrink-0 transition-all duration-300">
    <!-- Brand Logo -->
    <div class="h-16 flex items-center gap-3 px-6 border-b border-gray-700/40">
        <!-- Purple Wavy Logo Icon -->
        <svg class="w-8 h-8 text-[#9e6de0]" viewBox="0 0 36 36" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M5 26L11 10L17 24L23 10L29 26" stroke="currentColor" stroke-width="5" stroke-linecap="round" stroke-linejoin="round"/>
        </svg>
        <span class="text-white text-xl font-semibold tracking-wider">MONO</span>
    </div>

    <!-- Navigation Menu -->
    <nav class="mt-4">
        <ul id="sidebar-menu">
            <!-- Category Menu -->
            <li>
                <!-- Category Dropdown Button -->
                <button type="button" onclick="toggleSubmenu('category-submenu', 'cat-arrow')" 
                        class="w-full flex items-center justify-between px-6 py-3.5 text-sm font-medium text-gray-300 hover:bg-[#2f323a] hover:text-white transition focus:outline-none">
                    <span class="flex items-center gap-3">
                        <i class="fa-regular fa-file-lines text-base text-gray-400"></i>
                        Category
                    </span>
                    <i id="cat-arrow" class="fa-solid fa-chevron-right text-[10px] text-gray-500 transition-transform duration-200"></i>
                </button>

                <!-- Submenu (All & Add New) -->
                <ul id="category-submenu" class="hidden bg-[#1e2025]">
                    <div class="sub-menu">
                        <li>
                            <a class="sidenav-item-link flex items-center gap-2 pl-12 pr-6 py-2.5 text-sm text-gray-400 hover:text-white hover:bg-[#2a2d35] transition" href="all-cat.php">
                                <span class="nav-text">All</span>
                            </a>
                        </li>
                        <li>
                            <a class="sidenav-item-link flex items-center gap-2 pl-12 pr-6 py-2.5 text-sm text-gray-400 hover:text-white hover:bg-[#2a2d35] transition" href="add-cat.php">
                                <span class="nav-text">Add New</span>
                            </a>
                        </li>
                    </div>
                </ul>
            </li>

            <!-- Product Menu -->
            <li>
                <!-- Product Dropdown Button -->
                <button type="button" onclick="toggleSubmenu('product-submenu', 'prod-arrow')" 
                        class="w-full flex items-center justify-between px-6 py-3.5 text-sm font-medium text-gray-300 hover:bg-[#2f323a] hover:text-white transition focus:outline-none">
                    <span class="flex items-center gap-3">
                        <i class="fa-solid fa-box-open text-base text-gray-400"></i>
                        Product
                    </span>
                    <i id="prod-arrow" class="fa-solid fa-chevron-right text-[10px] text-gray-500 transition-transform duration-200"></i>
                </button>

                <!-- Submenu (All & Add New) -->
                <ul id="product-submenu" class="hidden bg-[#1e2025]">
                    <div class="sub-menu">
                        <li>
                            <a class="sidenav-item-link flex items-center gap-2 pl-12 pr-6 py-2.5 text-sm text-gray-400 hover:text-white hover:bg-[#2a2d35] transition" href="all-product.php">
                                <span class="nav-text">All</span>
                            </a>
                        </li>
                        <li>
                            <a class="sidenav-item-link flex items-center gap-2 pl-12 pr-6 py-2.5 text-sm text-gray-400 hover:text-white hover:bg-[#2a2d35] transition" href="product-add.php">
                                <span class="nav-text">Add New</span>
                            </a>
                        </li>
                    </div>
                </ul>
            </li>
        </ul>
    </nav>
</aside>

<!-- Right Side Wrapper (Topbar + Content + Footer) -->
<div class="flex-1 flex flex-col min-w-0">