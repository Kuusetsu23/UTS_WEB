<x-default-layout title="Category" section_title="Category List">
    <div class="bg-white p-6 rounded-lg shadow-md">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="border-b bg-gray-50">
                    <th class="py-3 px-4">#</th>
                    <th class="py-3 px-4">Category Name</th>
                    <th class="py-3 px-4 text-center">Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($Category as $Category)
                    <tr class="border-b hover:bg-gray-50">
                        <td class="py-3 px-4">{{ $loop->iteration }}</td>
                        <td class="py-3 px-4 font-semibold">{{ $Category->name }}</td>
                        <td class="py-3 px-4 text-center">
                            <div class="flex justify-center gap-2">
                                <button class="p-2 bg-yellow-500 text-white rounded hover:bg-yellow-600">
                                    <i class="ph ph-pencil"></i>
                                </button>
                                <button class="p-2 bg-red-500 text-white rounded hover:bg-red-600">
                                    <i class="ph ph-trash"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="py-8 text-center text-zinc-400">No category found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</x-default-layout>