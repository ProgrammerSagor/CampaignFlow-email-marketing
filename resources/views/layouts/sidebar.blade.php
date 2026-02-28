 <aside id="sidebar"
     class="absolute inset-y-0 left-0 z-30 flex-shrink-0 hidden w-64 overflow-y-auto text-white transition duration-200 ease-in-out transform -translate-x-full bg-primary sidebar md:block md:relative md:translate-x-0 md:z-auto">
     <div class="p-4">
         <h2 class="text-2xl font-semibold text-white">CampaignFlow</h2>
     </div>
     <nav class="mt-6">
         <a href="{{ route('dashboard') }}"
             class="{{ request()->routeIs('dashboard') ? 'bg-blue-500 text-white' : '' }} block py-2.5 px-4 rounded transition duration-200 hover:bg-indigo-700">
             <i class="mr-2 fas fa-tachometer-alt"></i> Dashboard
         </a>
         <a href="{{ route('customers.import.form') }}"
             class="{{ request()->routeIs('customers.import.form') ? 'bg-blue-500 text-white' : '' }} block py-2.5 px-4 rounded transition duration-200 hover:bg-indigo-700">
             <i class="fa-solid fa-file-import"></i> Import Customers
         </a>
         <a href="{{ route('customers.index') }}"
             class="{{ request()->routeIs('customers.index') ? 'bg-blue-500 text-white' : '' }} block py-2.5 px-4 rounded transition duration-200 hover:bg-indigo-700">
             <i class="fa-solid fa-users"></i> Customers
         </a>

         <a href="{{ route('customers.export') }}" onclick="return handleExport(event)"
             class="block py-2.5 px-4 rounded transition duration-200 hover:bg-indigo-700">
             <i class="fa-solid fa-download"></i> Export Customers
         </a>
         <a href="{{ route('templates.index') }}"
             class="{{ request()->routeIs('templates.index') ? 'bg-blue-500 text-white' : '' }} block py-2.5 px-4 rounded transition duration-200 hover:bg-indigo-700">
             <i class="mr-2 fas fa-envelope"></i> Email Template
         </a>
         <a href="{{ route('email-logs.index') }}"
             class="{{ request()->routeIs('email-logs.index') ? 'bg-blue-500 text-white' : '' }} block py-2.5 px-4 rounded transition duration-200 hover:bg-indigo-700">
             <i class="fa-solid fa-paper-plane"></i> Email Log
         </a>
         <a href="{{ route('profile.edit') }}"
             class="{{ request()->routeIs('profile.edit') ? 'bg-blue-500 text-white' : '' }} block py-2.5 px-4 rounded transition duration-200 hover:bg-indigo-700">
             <i class="fa-solid fa-gear"></i> Settings
         </a>


     </nav>


     {{-- <div id="overlay"
         class="fixed inset-0 z-50 flex flex-col items-center justify-center hidden bg-black bg-opacity-70 md:hidden"
         onclick="toggleSidebar()">
         <ul class="space-y-6 text-xl text-center text-white">
             <li>
                 <a href="{{ route('dashboard') }}" class="transition hover:text-gray-300"><i
                         class="mr-2 fas fa-tachometer-alt"></i> Dashboard</a>
             </li>

             <li>
                 <a href="{{ route('customers.index') }}" class="transition hover:text-gray-300"><i
                         class="fa-solid fa-file-import"></i> Import Customers
             </li>
             <li>
                 <a href="{{ route('customers.index') }}" class="transition hover:text-gray-300"><i
                         class="fa-solid fa-users"></i> Customers</a>
             </li>

             <li>
                 <a href="{{ route('customers.export') }}" onclick="return handleExport(event)"
                     class="transition hover:text-gray-300"><i class="fa-solid fa-download"></i> Export Customers</a>
             </li>


             <li>
                 <a href="{{ route('templates.index') }}" class="transition hover:text-gray-300"><i
                         class="mr-2 fas fa-envelope"></i> Email
                     Template</a>
             </li>

             <li>
                 <a href="" class="transition hover:text-gray-300"><i class="fa-solid fa-paper-plane"></i>Send
                     Email</a>
             </li>
             <li>
                 <a href="" class="transition hover:text-gray-300"><i class="fa-solid fa-gear"></i>Settings</a>
             </li>

         </ul>
     </div> --}}

 </aside>
