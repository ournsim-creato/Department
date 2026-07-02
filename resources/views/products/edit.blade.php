<x-app>
    <div class="py-12 px-4 max-w-2xl mx-auto bg-slate-50/50 min-h-screen flex items-center justify-center">
        <div class="bg-white w-full rounded-xl border border-slate-200 shadow-xl overflow-hidden">

            <div class="p-6 border-b border-slate-100 bg-slate-50/50">
                <h2 class="text-lg font-bold text-slate-900 flex items-center gap-2">
                    <i class="bi bi-pencil-square text-indigo-600"></i> Edit Student
                </h2>
                <p class="text-xs text-slate-500 mt-1">Modify structural metrics and image properties for this student
                    record.</p>
            </div>

            <form method="POST" action="{{ route('products.update', $product) }}" enctype="multipart/form-data"
                class="p-6 space-y-5">
                @csrf
                @method('PUT')

                <div class="space-y-1.5">
                    <label for="product_name"
                        class="block text-xs font-semibold text-slate-700 uppercase tracking-wider text-left">Student
                        Name</label>
                    <input type="text" id="product_name" name="name" required
                        value="{{ $product->name }}"
                        class="w-full text-sm text-slate-900 placeholder-slate-400 px-3.5 py-2.5 rounded-lg border border-slate-200 bg-slate-50/50 hover:border-slate-300 focus:bg-white focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10 transition-all outline-none">
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="space-y-1.5">
                        <label for="product_category"
                            class="block text-xs font-semibold text-slate-700 uppercase tracking-wider text-left">Department
                            Segment</label>
                        <select id="product_category" name="category_id" required
                            class="w-full text-sm text-slate-900 px-3.5 py-2.5 rounded-lg border border-slate-200 bg-slate-50/50 hover:border-slate-300 focus:bg-white focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10 transition-all outline-none cursor-pointer">
                            <option value="" disabled hidden>Select a department segment</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}" {{ $product->category_id == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="space-y-1.5">
                        <label for="product_email"
                            class="block text-xs font-semibold text-slate-700 uppercase tracking-wider text-left">Student Email</label>
                        <input type="email" id="product_email" name="email" required
                            value="{{ $product->email }}"
                            class="w-full text-sm text-slate-900 placeholder-slate-400 px-3.5 py-2.5 rounded-lg border border-slate-200 bg-slate-50/50 hover:border-slate-300 focus:bg-white focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10 transition-all outline-none">
                    </div>
                    <div class="space-y-1.5">
                        <label for="product_year"
                            class="block text-xs font-semibold text-slate-700 uppercase tracking-wider text-left">Year</label>
                        <select id="product_year" name="year" required
                            class="w-full text-sm text-slate-900 px-3.5 py-2.5 rounded-lg border border-slate-200 bg-slate-50/50 hover:border-slate-300 focus:bg-white focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10 transition-all outline-none cursor-pointer">
                            <option value="" disabled hidden>Select year</option>
                            <option value="1" {{ $product->year == 1 ? 'selected' : '' }}>1</option>
                            <option value="2" {{ $product->year == 2 ? 'selected' : '' }}>2</option>
                            <option value="3" {{ $product->year == 3 ? 'selected' : '' }}>3</option>
                            <option value="4" {{ $product->year == 4 ? 'selected' : '' }}>4</option>
                        </select>
                    </div>
                </div>

                <div class="space-y-1.5">
                    <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider text-left">Replace
                        Student Visual Media File</label>
                    <div class="flex items-center justify-center w-full">
                        <label
                            class="flex flex-col items-center justify-center w-full h-28 border-2 border-slate-200 border-dashed rounded-lg cursor-pointer bg-slate-50/50 hover:bg-slate-50 hover:border-indigo-300 transition-all duration-150 group">
                            <div class="flex flex-col items-center justify-center pt-4 pb-5">
                                <i
                                    class="bi bi-cloud-arrow-up-fill text-slate-400 group-hover:text-indigo-500 text-xl mb-1 transition-colors"></i>
                                <p class="text-xs text-slate-600 font-medium mt-1">Click to drop or select replacement
                                    file</p>
                                <p class="text-[10px] text-slate-400 mt-0.5">Leave blank to retain original student asset
                                </p>
                            </div>
                            <input type="file" name="image" accept="image/*" class="hidden" />
                        </label>
                    </div>
                </div>

                @if ($product->image)
                    <div class="p-4 rounded-lg bg-slate-50 border border-slate-200 flex items-center gap-4">
                        <button type="button"
                            class="relative w-16 h-16 rounded-md overflow-hidden border border-slate-200 bg-white flex-shrink-0 hover:ring-2 hover:ring-indigo-500 hover:ring-offset-2 transition-all cursor-pointer"
                            onclick="openImageModal('{{ asset("storage/$product->image") }}', '{{ $product->name }}')">
                            <img src="{{ asset("storage/$product->image") }}" alt="{{ $product->name }}"
                                class="w-full h-full object-cover">
                            <div class="absolute inset-0 bg-black/0 hover:bg-black/10 transition-colors flex items-center justify-center">
                                <i class="bi bi-search text-white text-lg opacity-0 hover:opacity-100 transition-opacity"></i>
                            </div>
                        </button>
                        <div>
                            <span class="block text-xs font-bold text-slate-400 uppercase tracking-wider">Active Resource
                                Asset</span>
                            <span
                                class="text-sm font-medium text-slate-700 truncate max-w-xs block mt-0.5">{{ basename($product->image) }}</span>
                            <span class="text-xs text-slate-500 mt-1 block">Click image to enlarge</span>
                        </div>
                    </div>
                @endif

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

                <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-100 mt-6">
                    <a href="{{ url()->previous() }}"
                        class="inline-flex items-center justify-center bg-white hover:bg-slate-50 text-slate-700 text-sm font-medium px-4 py-2.5 rounded-lg border border-slate-200 shadow-sm transition-colors duration-150 cursor-pointer">
                        Cancel
                    </a>
                    <button type="submit"
                        class="bg-slate-900 hover:bg-slate-800 text-white text-sm font-semibold px-5 py-2.5 rounded-lg border border-slate-900 shadow-sm transition-colors duration-150 cursor-pointer">
                        Update Student Record
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app>