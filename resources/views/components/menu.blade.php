 <!-- Sidebar with Active Users -->
            <div class="w-80">
                <!-- Online Users -->
                <div class="bg-white rounded-lg shadow-sm p-4 mb-6">
                    <h3 class="font-semibold text-gray-700 mb-3 flex items-center">
                        <span class="w-2 h-2 bg-green-500 rounded-full mr-2"></span>
                        Active Users (<span id="onlineCount">1</span>)
                    </h3>
                    <div id="onlineUsers" class="space-y-2">
                        <span
                            class="inline-flex items-center px-3 py-2 rounded-full text-sm font-medium bg-green-100 text-green-800">
                            <span class="w-2 h-2 bg-green-500 rounded-full mr-2"></span>
                            {{ auth()->user()->name }} (You)
                        </span>
                    </div>
                </div>

                <!-- Quick Actions -->
                <div class="bg-white rounded-lg shadow-sm p-4">
                    <h3 class="font-semibold text-gray-700 mb-3">Quick Actions</h3>
                    <div class="space-y-2">
                        <button id="clearChat"
                            class="w-full text-left px-3 py-2 text-sm text-red-600 hover:bg-red-50 rounded">
                            🗑️ Clear Chat History
                        </button>
                        <button id="exportChat"
                            class="w-full text-left px-3 py-2 text-sm text-blue-600 hover:bg-blue-50 rounded">
                            💾 Export Chat
                        </button>

                    </div>
                </div>
            </div>
