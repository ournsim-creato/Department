<x-app>
    <div class="space-y-8 p-6 max-w-7xl mx-auto bg-slate-50/50 min-h-screen">
        <div
            class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4 pb-6 border-b border-slate-200">
            <div>
                <h1 class="text-2xl font-bold tracking-tight text-slate-900">Department Management</h1>
                <p class="text-sm text-slate-500 mt-1">Control your department structural listings, student records,
                    and taxonomies.</p>
            </div>
            <div class="flex items-center gap-3 w-full md:w-auto">

                <button type="button" onclick="toggleCategoryModal(true)"
                    class="inline-flex items-center justify-center gap-2 bg-white hover:bg-slate-50 text-slate-700 text-sm font-medium px-4 py-2.5 rounded-lg border border-slate-200 shadow-sm transition-colors duration-150 w-full md:w-auto">
                    <i class="bi bi-tag-fill"></i> Add Department
                </button>
                @include('categories.create')

                <button type="button" onclick="toggleProductModal(true)"
                    class="inline-flex items-center justify-center gap-2 bg-slate-900 hover:bg-slate-800 text-white text-sm font-medium px-4 py-2.5 rounded-lg border border-slate-900 shadow-sm transition-colors duration-150 w-full md:w-auto cursor-pointer">
                    <i class="bi bi-plus-lg"></i> Add Student
                </button>
                @include('products.create')
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">

            <div
                class="lg:col-span-8 bg-white border border-slate-200 rounded-xl shadow-sm overflow-hidden flex flex-col justify-between">
                <div>
                    <div class="flex items-center justify-between p-5 border-b border-slate-100">
                        <h2 class="text-sm font-semibold text-slate-900 flex items-center gap-2">
                            <i class="bi bi-box-seam-fill text-indigo-600"></i> Department Student Records
                        </h2>
                        <span
                            class="inline-flex items-center bg-slate-100 text-slate-700 text-xs font-medium px-2.5 py-1 rounded-full">
                            {{ count($products) }} Listed
                        </span>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse align-middle">
                            <thead>
                                <tr class="bg-slate-50/70 border-b border-slate-200/80">
                                    <th
                                        class="w-16 pl-6 pr-3 py-3 text-[11px] font-bold uppercase tracking-wider text-slate-500">
                                        ID</th>
                                    <th class="px-4 py-3 text-[11px] font-bold uppercase tracking-wider text-slate-500">
                                        Student Information</th>
                                    <th class="px-4 py-3 text-[11px] font-bold uppercase tracking-wider text-slate-500">
                                        Department</th>
                                    <th class="px-4 py-3 text-[11px] font-bold uppercase tracking-wider text-slate-500">
                                        Gmail</th>
                                    <th class="px-4 py-3 text-[11px] font-bold uppercase tracking-wider text-slate-500">
                                        Year</th>
                                    <th
                                        class="w-28 pl-3 pr-6 py-3 text-[11px] font-bold uppercase tracking-wider text-slate-500 text-right">
                                        Actions</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                @forelse ($products as $product)
                                    <tr class="hover:bg-slate-50/50 transition-colors duration-100">
                                        <td class="pl-6 pr-3 py-4 text-xs font-mono text-slate-400">#{{ $product->id }}</td>
                                        <td class="px-4 py-4">
                                            <div class="flex items-center gap-3">
                                                <button type="button" onclick="openImageModal('{{ asset("storage/{$product->image}") }}', '{{ $product->name }}')"
                                                    class="w-11 h-11 rounded-lg border border-slate-200 object-cover bg-slate-50 hover:ring-2 hover:ring-indigo-500 transition-all overflow-hidden cursor-pointer flex-shrink-0">
                                                    <img src="{{ asset("storage/{$product->image}") }}"
                                                        alt="{{ $product->name }}"
                                                        class="w-full h-full object-cover">
                                                </button>
                                                <div>
                                                    <span
                                                        class="block text-sm font-medium text-slate-900">{{ $product->name }}</span>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="px-4 py-4">
                                            <span
                                                class="inline-flex items-center px-2.5 py-1 rounded-md text-xs font-medium bg-slate-100 text-slate-800 border border-slate-200/60">
                                                {{ $product->category->name }}
                                            </span>
                                        </td>
                                        <td class="px-4 py-4 text-sm text-slate-700">
                                            {{ $product->email }}
                                        </td>
                                        <td class="px-4 py-4">
                                            <span
                                                class="text-sm font-semibold text-slate-900">{{ $product->year }}</span>
                                        </td>
                                        <td class="pl-3 pr-6 py-4 text-right">
                                            <div class="inline-flex items-center gap-1.5">
                                                <a href="{{ route('products.edit', $product->id) }}"
                                                    class="w-8 h-8 inline-flex items-center justify-center rounded-md border border-slate-200 bg-white text-amber-600 hover:bg-amber-50 hover:border-amber-200 transition-all duration-150"
                                                    title="Edit row">
                                                    <i class="bi bi-pencil-fill text-xs"></i>
                                                </a>
                                                <form action="{{ route('products.destroy', $product->id) }}" method="POST"
                                                    class="inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit"
                                                        class="w-8 h-8 inline-flex items-center justify-center rounded-md border border-slate-200 bg-white text-rose-600 hover:bg-rose-50 hover:border-rose-200 transition-all duration-150"
                                                        onclick="return confirm('Delete student permanence?')"
                                                        title="Purge row">
                                                        <i class="bi bi-trash3-fill text-xs"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center py-12 px-4 text-slate-500">
                                            <i class="bi bi-inbox block text-3xl mb-3 text-slate-300"></i>
                                            <span class="text-sm block">No students found in system index.</span>
                                            <a href="javascript:void(0)" onclick="toggleProductModal(true)"
                                                class="text-indigo-600 hover:text-indigo-700 font-medium text-sm inline-block mt-1 transition-colors cursor-pointer">
                                                Create student record
                                            </a>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div
                class="lg:col-span-4 bg-white border border-slate-200 rounded-xl shadow-sm overflow-hidden flex flex-col justify-between">
                <div>
                    <div class="p-5 border-b border-slate-100">
                        <h2 class="text-sm font-semibold text-slate-900 flex items-center gap-2">
                            <i class="bi bi-tags-fill text-emerald-600"></i> Department Segments
                        </h2>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse align-middle">
                            <thead>
                                <tr class="bg-slate-50/70 border-b border-slate-200/80">
                                    <th
                                        class="pl-6 pr-3 py-3 text-[11px] font-bold uppercase tracking-wider text-slate-500">
                                        Department Title</th>
                                    <th
                                        class="w-24 pl-3 pr-6 py-3 text-[11px] font-bold uppercase tracking-wider text-slate-500 text-right">
                                        Actions</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                @forelse ($categories as $category)
                                    <tr class="hover:bg-slate-50/50 transition-colors duration-100">
                                        <td class="pl-6 pr-3 py-4">
                                            <div class="flex items-center gap-2.5">
                                                <span
                                                    class="w-2 h-2 rounded-full bg-emerald-500 ring-4 ring-emerald-50"></span>
                                                <span
                                                    class="text-sm font-medium text-slate-800">{{ $category->name }}</span>
                                            </div>
                                        </td>
                                        <td class="pl-3 pr-6 py-4 text-right">
                                            <div class="inline-flex items-center gap-1.5">
                                                <a href="{{ route('categories.edit', $category->id) }}"
                                                    class="w-8 h-8 inline-flex items-center justify-center rounded-md border border-slate-200 bg-white text-amber-600 hover:bg-amber-50 hover:border-amber-200 transition-all duration-150"
                                                    title="Edit hierarchy">
                                                    <i class="bi bi-pencil-fill text-xs"></i>
                                                </a>
                                                <form action="{{ route('categories.destroy', $category->id) }}"
                                                    method="POST" class="inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit"
                                                        class="w-8 h-8 inline-flex items-center justify-center rounded-md border border-slate-200 bg-white text-rose-600 hover:bg-rose-50 hover:border-rose-200 transition-all duration-150"
                                                        onclick="return confirm('Delete department?')"
                                                        title="Purge hierarchy">
                                                        <i class="bi bi-trash3-fill text-xs"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="2" class="text-center py-12 px-4 text-slate-500">
                                            <i class="bi bi-folder-x block text-3xl mb-3 text-slate-300"></i>
                                            <span class="text-sm block">No departments configured.</span>
                                            <a href="javascript:void(0)" onclick="toggleCategoryModal(true)"
                                                class="text-emerald-600 hover:text-emerald-700 font-medium text-sm inline-block mt-1 transition-colors">
                                                Add entry
                                            </a>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <!-- Image Modal -->
    <div id="imageModal" class="fixed inset-0 z-50 hidden bg-slate-900/50 backdrop-blur-sm flex items-center justify-center p-4"
        onclick="if(event.target === this) closeImageModal()">
        <div class="relative max-w-4xl w-full max-h-[90vh] bg-white rounded-xl shadow-2xl overflow-hidden">
            <button type="button" onclick="closeImageModal()"
                class="absolute top-4 right-4 z-10 w-8 h-8 inline-flex items-center justify-center rounded-lg bg-slate-900/50 text-white hover:bg-slate-900 transition-colors">
                <i class="bi bi-x-lg"></i>
            </button>
            <img id="modalImage" src="" alt="Full view"
                class="w-full h-full object-contain">
        </div>
    </div>

    <script>
        function openImageModal(imageSrc, imageName) {
            const modal = document.getElementById('imageModal');
            const img = document.getElementById('modalImage');
            img.src = imageSrc;
            img.alt = imageName;
            modal.classList.remove('hidden');
            modal.classList.add('flex');
            document.body.style.overflow = 'hidden';
        }

        function closeImageModal() {
            const modal = document.getElementById('imageModal');
            modal.classList.add('hidden');
            modal.classList.remove('flex');
            document.body.style.overflow = 'auto';
        }

        // Close on Escape key
        document.addEventListener('keydown', function(event) {
            if (event.key === 'Escape') {
                closeImageModal();
            }
        });
    </script>
</x-app>