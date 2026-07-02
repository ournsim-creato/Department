<div id="createProductModal"
    class="fixed inset-0 z-50 hidden bg-slate-900/40 backdrop-blur-sm transition-opacity duration-300 flex items-center justify-center p-4 overflow-y-auto">

    <div class="relative bg-white w-full max-w-xl rounded-xl border border-slate-200 shadow-2xl transform transition-all duration-300 scale-95 opacity-0 my-auto"
        id="modalCard">

        <div class="flex items-center justify-between p-4 border-b border-slate-100">
            <div>
                <h2 class="text-base font-bold text-slate-900">Create New Student</h2>
                <p class="text-xs text-slate-500 mt-0.5">Fill out structural metrics to deploy a new student record.</p>
            </div>
            <button type="button" onclick="toggleProductModal(false)"
                class="w-8 h-8 inline-flex items-center justify-center rounded-lg text-slate-400 hover:bg-slate-50 hover:text-slate-600 transition-colors cursor-pointer">
                <i class="bi bi-xl"></i>
            </button>
        </div>

        <form method="POST" action="{{ route('products.store') }}" enctype="multipart/form-data" class="p-6">
            @csrf

            <div class="space-y-1.5">
                <label for="product_name"
                    class="block text-xs font-semibold text-slate-700 uppercase tracking-wider">Student Name</label>
                <input type="text" id="product_name" name="name" required placeholder="Enter student name"
                    class="w-full text-sm text-slate-900 placeholder-slate-400 px-3.5 py-2.5 rounded-lg border border-slate-200 bg-slate-50/50 hover:border-slate-300 focus:bg-white focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10 transition-all outline-none">
            </div>

            <div class="space-y-1.5">
                <label for="product_email"
                    class="block text-xs font-semibold text-slate-700 uppercase tracking-wider">Student Email</label>
                <input type="email" id="product_email" name="email" required placeholder="student@example.com"
                    class="w-full text-sm text-slate-900 placeholder-slate-400 px-3.5 py-2.5 rounded-lg border border-slate-200 bg-slate-50/50 hover:border-slate-300 focus:bg-white focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10 transition-all outline-none">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div class="space-y-1.5">
                    <label for="product_category"
                        class="block text-xs font-semibold text-slate-700 uppercase tracking-wider">Department
                        </label>
                    <div class="relative">
                        <select id="product_category" name="category_id" required
                            class="w-full text-sm text-slate-900 px-3.5 py-2.5 rounded-lg border border-slate-200 bg-slate-50/50 hover:border-slate-300 focus:bg-white focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10 transition-all outline-none appearance-none cursor-pointer">
                            <option value="" disabled selected hidden>Select a department</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}">{{ $category->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="space-y-1.5">
                    <label for="product_year"
                        class="block text-xs font-semibold text-slate-700 uppercase tracking-wider">Year</label>
                    <select id="product_year" name="year" required
                        class="w-full text-sm text-slate-900 px-3.5 py-2.5 rounded-lg border border-slate-200 bg-slate-50/50 hover:border-slate-300 focus:bg-white focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10 transition-all outline-none appearance-none cursor-pointer">
                        <option value="" disabled selected hidden>Select year</option>
                        <option value="1">1</option>
                        <option value="2">2</option>
                        <option value="3">3</option>
                        <option value="4">4</option>
                    </select>
                </div>
            </div>

            <div class="space-y-1.5">
                <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider">Student Visual
                    File</label>
                <div class="flex items-center justify-center w-full">
                    <label
                        class="flex flex-col items-center justify-center w-full h-32 border-2 border-slate-200 border-dashed rounded-lg cursor-pointer bg-slate-50/50 hover:bg-slate-50 hover:border-indigo-300 transition-all duration-150 group">
                        <div class="flex flex-col items-center justify-center pt-5 pb-6">
                            <i
                                class="bi bi-cloud-arrow-up-fill text-slate-400 group-hover:text-indigo-500 text-xl mb-1 transition-colors"></i>
                            <p class="text-xs text-slate-600 font-medium mt-1">Click to drop or choose local media file
                            </p>
                            <p class="text-[10px] text-slate-400 mt-0.5">PNG, JPG, or WEBP formats allowed</p>
                        </div>
                        <input type="file" name="image" required class="hidden" />
                    </label>
                </div>
            </div>

            <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-100 mt-6">
                <button type="button" onclick="toggleProductModal(false)"
                    class="bg-white hover:bg-slate-50 text-slate-700 text-sm font-medium px-4 py-2 rounded-lg border border-slate-200 shadow-sm transition-colors duration-150 cursor-pointer">
                    Discard
                </button>
                <button type="submit"
                    class="bg-slate-900 hover:bg-slate-800 text-white text-sm font-semibold px-5 py-2 rounded-lg border border-slate-900 shadow-sm transition-colors duration-150 cursor-pointer">
                    Save Student
                </button>
            </div>
        </form>
    </div>
</div>
<script>
    function toggleProductModal(show) {
        const modal = document.getElementById('createProductModal');
        const card = document.getElementById('modalCard');

        if (show) {
            // Unhide layout container structure
            modal.classList.remove('hidden');
            modal.classList.add('flex');

            // Trigger smooth animation rendering states 
            setTimeout(() => {
                card.classList.remove('scale-95', 'opacity-0');
                card.classList.add('scale-100', 'opacity-100');
            }, 20);
        } else {
            // Apply collapsing animations
            card.classList.remove('scale-100', 'opacity-100');
            card.classList.add('scale-95', 'opacity-0');

            // Terminate base layer visibility layout grid on conclusion
            setTimeout(() => {
                modal.classList.remove('flex');
                modal.classList.add('hidden');
            }, 300);
        }
    }

    // Dismiss modal cleanly if container boundary background is targeted directly
    document.getElementById('createProductModal').addEventListener('click', function (e) {
        if (e.target === this) {
            toggleProductModal(false);
        }
    });
</script>