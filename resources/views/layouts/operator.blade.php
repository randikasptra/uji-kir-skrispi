<x-layouts.app>
    <div class="flex">
        <aside class="w-64 bg-white p-4 shadow">
            <h2 class="font-bold mb-4">Operator Menu</h2>
            <ul>
                <li><a href="/operator/dashboard">Dashboard</a></li>
            </ul>
        </aside>

        <main class="flex-1 p-4">
            {{ $slot }}
        </main>
    </div>
</x-layouts.app>