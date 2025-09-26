<nav class="bg-white shadow-sm border-b border-gray-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex h-16">
            <!-- Admin Logo/Brand -->
            <div class="flex-shrink-0 flex items-center">
                <a href="{{ route('admin.dashboard') }}" class="text-xl font-bold text-gray-800">
                    🛠️ Admin Panel
                </a>
            </div>
            
            <!-- Navigation Links -->
            <div class="hidden sm:flex sm:space-x-6 flex-1 justify-center items-center">
                    <!-- Dashboard -->
                    <a href="{{ route('admin.dashboard') }}" 
                       class="inline-flex items-center px-3 py-2 border-b-2 text-sm font-medium {{ request()->routeIs('admin.dashboard') ? 'border-indigo-500 text-gray-900' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300' }}">
                        📊 Dashboard
                    </a>
                    
                    <!-- Content Management -->
                    <div x-data="{ open: false }" class="relative">
                        <button @click="open = !open" 
                                class="inline-flex items-center px-3 py-2 border-b-2 text-sm font-medium {{ request()->routeIs('admin.users') || request()->routeIs('admin.memories') ? 'border-indigo-500 text-gray-900' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300' }}">
                            📝 Content
                            <svg class="ml-1 h-4 w-4" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                            </svg>
                        </button>
                        
                        <div x-show="open" @click.away="open = false" 
                             class="absolute left-0 mt-2 w-48 bg-white rounded-md shadow-lg py-1 z-50">
                            <a href="{{ route('admin.users') }}" 
                               class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 {{ request()->routeIs('admin.users') ? 'bg-indigo-50 text-indigo-700' : '' }}">
                                👥 Users
                            </a>
                            <a href="{{ route('admin.memories') }}" 
                               class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 {{ request()->routeIs('admin.memories') ? 'bg-indigo-50 text-indigo-700' : '' }}">
                                🎵 Memories
                            </a>
                        </div>
                    </div>
                    
                    <!-- E-commerce -->
                    <div x-data="{ open: false }" class="relative">
                        <button @click="open = !open" 
                                class="inline-flex items-center px-3 py-2 border-b-2 text-sm font-medium {{ request()->routeIs('admin.orders') || request()->routeIs('admin.subscriptions') ? 'border-indigo-500 text-gray-900' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300' }}">
                            🛒 E-commerce
                            <svg class="ml-1 h-4 w-4" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                            </svg>
                        </button>
                        
                        <div x-show="open" @click.away="open = false" 
                             class="absolute left-0 mt-2 w-48 bg-white rounded-md shadow-lg py-1 z-50">
                            <a href="{{ route('admin.orders') }}" 
                               class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 {{ request()->routeIs('admin.orders') ? 'bg-indigo-50 text-indigo-700' : '' }}">
                                🛒 Orders
                            </a>
                            <a href="{{ route('admin.subscriptions') }}" 
                               class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 {{ request()->routeIs('admin.subscriptions') ? 'bg-indigo-50 text-indigo-700' : '' }}">
                                💳 Subscriptions
                            </a>
                        </div>
                    </div>
                    
                    <!-- Marketing -->
                    <div x-data="{ open: false }" class="relative">
                        <button @click="open = !open" 
                                class="inline-flex items-center px-3 py-2 border-b-2 text-sm font-medium {{ request()->routeIs('admin.affiliates') || request()->routeIs('admin.affiliate-applications') || request()->routeIs('admin.email-templates') ? 'border-indigo-500 text-gray-900' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300' }}">
                            📈 Marketing
                            <svg class="ml-1 h-4 w-4" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                            </svg>
                        </button>
                        
                        <div x-show="open" @click.away="open = false" 
                             class="absolute left-0 mt-2 w-48 bg-white rounded-md shadow-lg py-1 z-50">
                            <a href="{{ route('admin.affiliates') }}" 
                               class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 {{ request()->routeIs('admin.affiliates') ? 'bg-indigo-50 text-indigo-700' : '' }}">
                                🤝 Affiliates
                            </a>
                            <a href="{{ route('admin.affiliate-applications') }}" 
                               class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 {{ request()->routeIs('admin.affiliate-applications') ? 'bg-indigo-50 text-indigo-700' : '' }}">
                                📝 Applications
                            </a>
                            <a href="{{ route('admin.email-templates') }}" 
                               class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 {{ request()->routeIs('admin.email-templates') ? 'bg-indigo-50 text-indigo-700' : '' }}">
                                📧 Email Templates
                            </a>
                        </div>
                    </div>
                    
                    <!-- Analytics -->
                    <a href="{{ route('admin.analytics') }}" 
                       class="inline-flex items-center px-3 py-2 border-b-2 text-sm font-medium {{ request()->routeIs('admin.analytics') ? 'border-indigo-500 text-gray-900' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300' }}">
                        📊 Analytics
                    </a>
                    
                    <!-- System -->
                    <div x-data="{ open: false }" class="relative">
                        <button @click="open = !open" 
                                class="inline-flex items-center px-3 py-2 border-b-2 text-sm font-medium {{ request()->routeIs('admin.audit-logs') || request()->routeIs('admin.backups') ? 'border-indigo-500 text-gray-900' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300' }}">
                            ⚙️ System
                            <svg class="ml-1 h-4 w-4" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                            </svg>
                        </button>
                        
                        <div x-show="open" @click.away="open = false" 
                             class="absolute left-0 mt-2 w-48 bg-white rounded-md shadow-lg py-1 z-50">
                            <a href="{{ route('admin.audit-logs') }}" 
                               class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 {{ request()->routeIs('admin.audit-logs') ? 'bg-indigo-50 text-indigo-700' : '' }}">
                                🔍 Audit Logs
                            </a>
                            <a href="{{ route('admin.backups') }}" 
                               class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 {{ request()->routeIs('admin.backups') ? 'bg-indigo-50 text-indigo-700' : '' }}">
                                💾 Backups
                            </a>
                            <a href="{{ route('admin.voice-clone-settings') }}" 
                               class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 {{ request()->routeIs('admin.voice-clone-settings') ? 'bg-indigo-50 text-indigo-700' : '' }}">
                                🎤 Voice Clone Settings
                            </a>
                        </div>
                    </div>
                </div>
        </div>
    </div>
    
    <!-- Mobile menu -->
    <div class="sm:hidden" id="mobile-menu">
        <div class="pt-2 pb-3 space-y-1">
            <a href="{{ route('admin.dashboard') }}" 
               class="block pl-3 pr-4 py-2 border-l-4 text-base font-medium {{ request()->routeIs('admin.dashboard') ? 'bg-indigo-50 border-indigo-500 text-indigo-700' : 'border-transparent text-gray-500 hover:text-gray-700 hover:bg-gray-50 hover:border-gray-300' }}">
                📊 Dashboard
            </a>
            
            <a href="{{ route('admin.users') }}" 
               class="block pl-3 pr-4 py-2 border-l-4 text-base font-medium {{ request()->routeIs('admin.users') ? 'bg-indigo-50 border-indigo-500 text-indigo-700' : 'border-transparent text-gray-500 hover:text-gray-700 hover:bg-gray-50 hover:border-gray-300' }}">
                👥 Users
            </a>
            
            <a href="{{ route('admin.memories') }}" 
               class="block pl-3 pr-4 py-2 border-l-4 text-base font-medium {{ request()->routeIs('admin.memories') ? 'bg-indigo-50 border-indigo-500 text-indigo-700' : 'border-transparent text-gray-500 hover:text-gray-700 hover:bg-gray-50 hover:border-gray-300' }}">
                🎵 Memories
            </a>
            
            <a href="{{ route('admin.orders') }}" 
               class="block pl-3 pr-4 py-2 border-l-4 text-base font-medium {{ request()->routeIs('admin.orders') ? 'bg-indigo-50 border-indigo-500 text-indigo-700' : 'border-transparent text-gray-500 hover:text-gray-700 hover:bg-gray-50 hover:border-gray-300' }}">
                🛒 Orders
            </a>
            
            <a href="{{ route('admin.subscriptions') }}" 
               class="block pl-3 pr-4 py-2 border-l-4 text-base font-medium {{ request()->routeIs('admin.subscriptions') ? 'bg-indigo-50 border-indigo-500 text-indigo-700' : 'border-transparent text-gray-500 hover:text-gray-700 hover:bg-gray-50 hover:border-gray-300' }}">
                💳 Subscriptions
            </a>
            
            <a href="{{ route('admin.affiliates') }}" 
               class="block pl-3 pr-4 py-2 border-l-4 text-base font-medium {{ request()->routeIs('admin.affiliates') ? 'bg-indigo-50 border-indigo-500 text-indigo-700' : 'border-transparent text-gray-500 hover:text-gray-700 hover:bg-gray-50 hover:border-gray-300' }}">
                🤝 Affiliates
            </a>
            
            <a href="{{ route('admin.audit-logs') }}" 
               class="block pl-3 pr-4 py-2 border-l-4 text-base font-medium {{ request()->routeIs('admin.audit-logs') ? 'bg-indigo-50 border-indigo-500 text-indigo-700' : 'border-transparent text-gray-500 hover:text-gray-700 hover:bg-gray-50 hover:border-gray-300' }}">
                🔍 Audit Logs
            </a>
            
            <a href="{{ route('admin.email-templates') }}" 
               class="block pl-3 pr-4 py-2 border-l-4 text-base font-medium {{ request()->routeIs('admin.email-templates') ? 'bg-indigo-50 border-indigo-500 text-indigo-700' : 'border-transparent text-gray-500 hover:text-gray-700 hover:bg-gray-50 hover:border-gray-300' }}">
                📧 Email Templates
            </a>
            
            <a href="{{ route('admin.analytics') }}" 
               class="block pl-3 pr-4 py-2 border-l-4 text-base font-medium {{ request()->routeIs('admin.analytics') ? 'bg-indigo-50 border-indigo-500 text-indigo-700' : 'border-transparent text-gray-500 hover:text-gray-700 hover:bg-gray-50 hover:border-gray-300' }}">
                📊 Analytics
            </a>
            
            <a href="{{ route('admin.affiliate-applications') }}" 
               class="block pl-3 pr-4 py-2 border-l-4 text-base font-medium {{ request()->routeIs('admin.affiliate-applications') ? 'bg-indigo-50 border-indigo-500 text-indigo-700' : 'border-transparent text-gray-500 hover:text-gray-700 hover:bg-gray-50 hover:border-gray-300' }}">
                📝 Applications
            </a>
            
            <a href="{{ route('admin.backups') }}" 
               class="block pl-3 pr-4 py-2 border-l-4 text-base font-medium {{ request()->routeIs('admin.backups') ? 'bg-indigo-50 border-indigo-500 text-indigo-700' : 'border-transparent text-gray-500 hover:text-gray-700 hover:bg-gray-50 hover:border-gray-300' }}">
                💾 Backups
            </a>
            
            <a href="{{ route('admin.voice-clone-settings') }}" 
               class="block pl-3 pr-4 py-2 border-l-4 text-base font-medium {{ request()->routeIs('admin.voice-clone-settings') ? 'bg-indigo-50 border-indigo-500 text-indigo-700' : 'border-transparent text-gray-500 hover:text-gray-700 hover:bg-gray-50 hover:border-gray-300' }}">
                🎤 Voice Clone Settings
            </a>
        </div>
    </div>
</nav>
