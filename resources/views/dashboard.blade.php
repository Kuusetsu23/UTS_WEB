<x-default-layout title="Dashboard" section_title="Dashboard">
    <div class="grid sm:grid-cols-2 md:grid-cols-3 gap-4">
        <div class="px-6 py-4 bg-sky-50 border hover:border-1.4 border-sky-400 space-y-1.5 shadow duration-200">
            <div class="text-zinc-600 text-sm">Total products</div>
            <div class="text-2xl font-bold">10</div>
        </div>

        <div class="px-6 py-4 bg-green-50 border hover:border-1.4 border-green-400 space-y-1.5 shadow duration-200">
            <div class="text-zinc-600 text-sm">Total Category</div>
            <div class="text-2xl font-bold">1</div>
        </div>
    </div>

    <div class="grid grid-cols-3 gap-4 mt-6">
        <div class="col-span-3 sm:col-span-2 overflow-x-auto">
            <table class="min-w-full bg-white shadow">
                <thead>
                    <tr class="border-b border-zinc-200 text-sm leading-normal">
                        <th class="py-3 px-6 text-left">#</th>
                        <th class="py-3 px-6 text-left">Product</th>
                        <th class="py-3 px-6 text-center">Total products</th>
                    </tr>
                </thead>
                <tbody class="text-zinc-700 text-sm font-light">
                    <tr class="border-b border-zinc-200 hover:bg-zinc-100">
                        <td class="py-3 px-6 text-left">1</td>
                        <td class="py-3 px-6 text-left">Nasi Goreng</td>
                        <td class="py-3 px-6 text-center">11</td>
                    </tr>
                    <tr class="border-b border-zinc-200 hover:bg-zinc-100">
                        <td class="py-3 px-6 text-left">2</td>
                        <td class="py-3 px-6 text-left">Nasi kuning</td>
                        <td class="py-3 px-6 text-center">20</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</x-default-layout>