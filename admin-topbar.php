<!-- Topbar -->
<header class="h-16 bg-[#f3f4f6] border-b border-gray-200 flex items-center justify-between px-6">
    <div class="flex items-center gap-4">
        <button id="toggleSidebar" class="text-gray-600 hover:text-gray-900 focus:outline-none">
            <i class="fa-solid fa-bars text-xl"></i>
        </button>
        <h1 class="text-2xl font-medium text-gray-600">Dashboard</h1>
    </div>

    <!-- Search Input -->
    <div class="relative hidden sm:block">
        <input type="text" id="categorySearchInput" placeholder="Search..." 
               class="w-64 bg-[#eaecef] text-sm text-gray-700 rounded-md py-2 pl-4 pr-10 border border-gray-200 focus:outline-none focus:ring-2 focus:ring-[#9e6de0]/50">
        <span class="absolute right-2 top-1/2 -translate-y-1/2 bg-gray-200 text-gray-500 text-xs font-semibold px-2 py-0.5 rounded border border-gray-300">/</span>
    </div>
    <a class="text-sm text-gray-600 hover:text-gray-900" href="admin-logout.php">Log out</a>
</header>