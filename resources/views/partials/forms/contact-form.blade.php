<form class="space-y-6">
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
        <div>
            <label for="first_name" class="block text-sm font-medium text-gray-700 mb-2">
                First Name
            </label>
            <input type="text" 
                   id="first_name" 
                   name="first_name"
                   class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500"
                   placeholder="John">
        </div>
        <div>
            <label for="last_name" class="block text-sm font-medium text-gray-700 mb-2">
                Last Name
            </label>
            <input type="text" 
                   id="last_name" 
                   name="last_name"
                   class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500"
                   placeholder="Doe">
        </div>
    </div>

    <div>
        <label for="email" class="block text-sm font-medium text-gray-700 mb-2">
            Email Address
        </label>
        <input type="email" 
               id="email" 
               name="email"
               class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500"
               placeholder="john@example.com">
    </div>

    <div>
        <label for="subject" class="block text-sm font-medium text-gray-700 mb-2">
            Subject
        </label>
        <input type="text" 
               id="subject" 
               name="subject"
               class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500"
               placeholder="How can we help?">
    </div>

    <div>
        <label for="message" class="block text-sm font-medium text-gray-700 mb-2">
            Message
        </label>
        <textarea id="message" 
                  name="message" 
                  rows="4"
                  class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500"
                  placeholder="Tell us about your project..."></textarea>
    </div>

    <div>
        <x-button variant="primary" size="lg" type="submit" class="w-full">
            Send Message
        </x-button>
    </div>
</form>
