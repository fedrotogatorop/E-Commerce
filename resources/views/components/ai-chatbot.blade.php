<div x-data="{ 
    open: false, 
    input: '', 
    isTyping: false,
    messages: [
        { text: 'Hello! I am your FedTech AI Assistant. I can help you make the best decisions for your tech needs. How can I assist you today?', isUser: false }
    ],
    send() {
        if (this.input.trim() === '') return;
        
        // Add user message
        this.messages.push({ text: this.input, isUser: true });
        
        const userInput = this.input;
        this.input = '';
        this.isTyping = true;
        
        // Auto-scroll to bottom
        this.$nextTick(() => {
            const container = this.$refs.messagesContainer;
            container.scrollTop = container.scrollHeight;
        });
        
        // Simulate AI thinking and response
        setTimeout(() => {
            let response = 'I am processing your request...';
            const lowerInput = userInput.toLowerCase();
            
            if (lowerInput.includes('recommend') || lowerInput.includes('suggest')) {
                response = '🎯 Based on my analysis, I recommend checking out our premium product line. Our AI algorithms show a 94% satisfaction rate among customers with similar preferences. Would you like me to show you the top picks?';
            } else if (lowerInput.includes('buy') || lowerInput.includes('purchase')) {
                response = '🛒 Great choice! I can help you complete your purchase. Our system offers secure checkout with multiple payment options. Would you like me to guide you through the process?';
            } else if (lowerInput.includes('decision') || lowerInput.includes('help')) {
                response = '🧠 I have analyzed millions of data points to assist you. Tell me more about what you are looking for, and I will provide tailored recommendations based on your needs.';
            } else if (lowerInput.includes('hello') || lowerInput.includes('hi') || lowerInput.includes('hey')) {
                response = '👋 Hello! I am FedTech AI, your intelligent shopping assistant. I can help with product recommendations, answer questions, or assist with your decisions. What brings you here today?';
            } else if (lowerInput.includes('price') || lowerInput.includes('cost')) {
                response = '💰 I can help you find the best value! Our pricing is optimized by AI to ensure you get the best deals. Would you like to see products within a specific budget range?';
            } else if (lowerInput.includes('thank')) {
                response = '😊 You are welcome! It is my pleasure to assist you. Is there anything else I can help you with?';
            } else {
                response = '🤖 I have noted your input. Let me analyze this and provide you with the best recommendations. In the meantime, feel free to explore our Shop page or ask me any other questions!';
            }

            this.isTyping = false;
            this.messages.push({ text: response, isUser: false });
            
            // Auto-scroll to bottom
            this.$nextTick(() => {
                const container = this.$refs.messagesContainer;
                container.scrollTop = container.scrollHeight;
            });
        }, 1200);
    }
}" 
class="fixed bottom-4 right-4 sm:bottom-6 sm:right-6 z-50 font-inter"
x-cloak>

    <!-- Chat Trigger Button -->
    <button 
        @click="open = !open" 
        x-show="!open"
        x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="opacity-0 scale-75"
        x-transition:enter-end="opacity-100 scale-100"
        class="group relative w-14 h-14 sm:w-16 sm:h-16 rounded-2xl bg-gradient-to-br from-purple-600 to-indigo-600 text-white shadow-lg shadow-purple-500/30 hover:shadow-purple-500/50 transition-all duration-300 hover:scale-105 flex items-center justify-center"
    >
        <!-- Pulse effect -->
        <div class="absolute inset-0 rounded-2xl bg-gradient-to-br from-purple-600 to-indigo-600 animate-ping opacity-20"></div>
        
        <!-- AI Icon -->
        <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7 sm:h-8 sm:w-8 relative z-10" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z" />
        </svg>
        
        <!-- Notification dot -->
        <span class="absolute -top-1 -right-1 w-4 h-4 bg-green-400 rounded-full border-2 border-[#0a0a0f] animate-pulse"></span>
    </button>

    <!-- Chat Window -->
    <div 
        x-show="open" 
        x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="opacity-0 scale-90 translate-y-4"
        x-transition:enter-end="opacity-100 scale-100 translate-y-0"
        x-transition:leave="transition ease-in duration-200"
        x-transition:leave-start="opacity-100 scale-100 translate-y-0"
        x-transition:leave-end="opacity-0 scale-90 translate-y-4"
        class="w-[calc(100vw-2rem)] sm:w-96 h-[500px] sm:h-[550px] rounded-2xl overflow-hidden flex flex-col shadow-2xl shadow-purple-900/30"
        style="background: rgba(10, 10, 15, 0.95); backdrop-filter: blur(20px); border: 1px solid rgba(139, 92, 246, 0.2);"
    >
        <!-- Header -->
        <div class="px-4 py-4 flex items-center justify-between border-b border-gray-800/50" style="background: linear-gradient(135deg, rgba(139, 92, 246, 0.15) 0%, rgba(99, 102, 241, 0.1) 100%);">
            <div class="flex items-center space-x-3">
                <div class="relative">
                    <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-purple-500 to-indigo-600 flex items-center justify-center">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                        </svg>
                    </div>
                    <span class="absolute -bottom-0.5 -right-0.5 w-3 h-3 bg-green-400 rounded-full border-2 border-[#0a0a0f]"></span>
                </div>
                <div>
                    <h3 class="font-semibold text-white text-sm">FedTech AI</h3>
                    <p class="text-xs text-green-400 flex items-center">
                        <span class="w-1.5 h-1.5 bg-green-400 rounded-full mr-1.5 animate-pulse"></span>
                        Online • Ready to help
                    </p>
                </div>
            </div>
            <button @click="open = false" class="w-8 h-8 rounded-lg bg-gray-800/50 hover:bg-gray-700/50 flex items-center justify-center text-gray-400 hover:text-white transition-all duration-200">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd" />
                </svg>
            </button>
        </div>

        <!-- Messages Area -->
        <div x-ref="messagesContainer" class="flex-1 p-4 overflow-y-auto space-y-4" style="scrollbar-width: thin; scrollbar-color: #8b5cf6 #1a1a2e;">
            <template x-for="(msg, index) in messages" :key="index">
                <div :class="msg.isUser ? 'flex justify-end' : 'flex justify-start'" class="animate-fade-in">
                    <div class="flex items-end space-x-2 max-w-[85%]" :class="msg.isUser ? 'flex-row-reverse space-x-reverse' : ''">
                        <!-- Avatar -->
                        <div x-show="!msg.isUser" class="w-7 h-7 rounded-lg bg-gradient-to-br from-purple-500 to-indigo-600 flex-shrink-0 flex items-center justify-center">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                            </svg>
                        </div>
                        
                        <!-- Message bubble -->
                        <div 
                            :class="msg.isUser 
                                ? 'bg-gradient-to-br from-purple-600 to-indigo-600 text-white rounded-2xl rounded-br-md' 
                                : 'bg-gray-800/80 text-gray-200 rounded-2xl rounded-bl-md border border-gray-700/50'"
                            class="px-4 py-3 shadow-lg"
                        >
                            <p x-text="msg.text" class="text-sm leading-relaxed"></p>
                        </div>
                    </div>
                </div>
            </template>
            
            <!-- Typing indicator -->
            <div x-show="isTyping" class="flex justify-start animate-fade-in">
                <div class="flex items-end space-x-2 max-w-[85%]">
                    <div class="w-7 h-7 rounded-lg bg-gradient-to-br from-purple-500 to-indigo-600 flex-shrink-0 flex items-center justify-center">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                        </svg>
                    </div>
                    <div class="bg-gray-800/80 text-gray-200 rounded-2xl rounded-bl-md border border-gray-700/50 px-4 py-3">
                        <div class="flex space-x-1.5">
                            <span class="w-2 h-2 bg-purple-400 rounded-full animate-bounce" style="animation-delay: 0ms;"></span>
                            <span class="w-2 h-2 bg-purple-400 rounded-full animate-bounce" style="animation-delay: 150ms;"></span>
                            <span class="w-2 h-2 bg-purple-400 rounded-full animate-bounce" style="animation-delay: 300ms;"></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="px-4 py-2 border-t border-gray-800/50 overflow-x-auto">
            <div class="flex space-x-2">
                <button @click="input = 'Recommend a product for me'; send()" class="flex-shrink-0 px-3 py-1.5 text-xs bg-gray-800/50 hover:bg-purple-500/20 border border-gray-700/50 hover:border-purple-500/30 rounded-full text-gray-400 hover:text-purple-400 transition-all duration-200">
                    💡 Recommend
                </button>
                <button @click="input = 'Help me make a decision'; send()" class="flex-shrink-0 px-3 py-1.5 text-xs bg-gray-800/50 hover:bg-purple-500/20 border border-gray-700/50 hover:border-purple-500/30 rounded-full text-gray-400 hover:text-purple-400 transition-all duration-200">
                    🧠 Help decide
                </button>
                <button @click="input = 'Show me the best deals'; send()" class="flex-shrink-0 px-3 py-1.5 text-xs bg-gray-800/50 hover:bg-purple-500/20 border border-gray-700/50 hover:border-purple-500/30 rounded-full text-gray-400 hover:text-purple-400 transition-all duration-200">
                    💰 Best deals
                </button>
            </div>
        </div>

        <!-- Input Area -->
        <div class="p-4 border-t border-gray-800/50" style="background: rgba(17, 17, 27, 0.5);">
            <form @submit.prevent="send" class="relative">
                <input 
                    type="text" 
                    x-model="input" 
                    placeholder="Type your message..." 
                    class="w-full bg-gray-900/50 text-white rounded-xl pl-4 pr-12 py-3.5 text-sm border border-gray-700/50 focus:border-purple-500 focus:ring-0 focus:outline-none transition-all duration-300 placeholder-gray-500"
                >
                <button 
                    type="submit" 
                    class="absolute right-2 top-1/2 -translate-y-1/2 w-9 h-9 rounded-lg bg-gradient-to-r from-purple-600 to-indigo-600 text-white flex items-center justify-center hover:opacity-90 transition-opacity disabled:opacity-50"
                    :disabled="!input.trim()"
                >
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor">
                        <path d="M10.894 2.553a1 1 0 00-1.788 0l-7 14a1 1 0 001.169 1.409l5-1.429A1 1 0 009 15.571V11a1 1 0 112 0v4.571a1 1 0 00.725.962l5 1.428a1 1 0 001.17-1.408l-7-14z" />
                    </svg>
                </button>
            </form>
            <p class="text-center mt-2 text-[10px] text-gray-600 uppercase tracking-wider">
                Powered by FedTech AI Engine
            </p>
        </div>
    </div>

    <style>
        @keyframes fade-in {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .animate-fade-in {
            animation: fade-in 0.3s ease-out forwards;
        }
    </style>
</div>
