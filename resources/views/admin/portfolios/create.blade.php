@extends('admin.layouts.master')

@section('title', 'إضافة مشروع جديد')

@section('page_icon')
    <i class="fa-solid fa-plus text-wood-600"></i>
@endsection

@section('page_title', 'إضافة عمل / مشروع لمعرض الأعمال')
@section('page_subtitle', 'إضافة سريعة بالاسم والصور فقط، أو إضافة مشروع متكامل بالمواصفات والملفات')

@section('page_actions')
    <a href="{{ route('admin.portfolios.index') }}" class="inline-flex items-center gap-2 px-4 py-2.5 bg-slate-200 hover:bg-slate-300 text-slate-700 text-xs font-bold rounded-xl transition">
        <i class="fa-solid fa-arrow-right"></i>
        <span>معرض الأعمال</span>
    </a>
@endsection

@section('content')
<form method="POST" action="{{ route('admin.portfolios.store') }}" enctype="multipart/form-data" class="space-y-6" id="portfolioForm">
    @csrf

    <!-- Quick Mode Banner & Controls -->
    <div class="bg-gradient-to-r from-wood-50 via-amber-50/50 to-white rounded-2xl p-5 border border-wood-200/80 shadow-xs flex flex-wrap items-center justify-between gap-4">
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 rounded-xl bg-wood-600 text-white flex items-center justify-center text-lg shadow-sm">
                <i class="fa-solid fa-bolt"></i>
            </div>
            <div>
                <h3 class="text-sm font-bold text-slate-900">نمط الإضافة السريع كمعرض صور (Quick Gallery Mode)</h3>
                <p class="text-xs text-slate-600">يكفيك إدخال اسم المشروع ورفع مجموعة الصور فقط ليعمل المعرض فوراً وبأعلى أداء.</p>
            </div>
        </div>

        <button type="button" onclick="toggleDetailedFields()" id="toggleDetailsBtn" class="px-4 py-2 bg-white hover:bg-slate-50 border border-slate-200 rounded-xl text-xs font-bold text-slate-700 shadow-xs transition flex items-center gap-2">
            <i class="fa-solid fa-sliders text-wood-600"></i>
            <span id="toggleDetailsText">إظهار الحقول والمواصفات التفصيلية</span>
        </button>
    </div>

    <!-- Essential Info Card: Name & Photos -->
    <div class="bg-white rounded-2xl p-6 sm:p-8 border border-slate-200/80 shadow-xs space-y-6">
        <h2 class="text-base font-bold text-slate-800 border-b border-slate-100 pb-3 flex items-center gap-2">
            <i class="fa-solid fa-camera-retro text-wood-600"></i>
            <span>البيانات الأساسية وصور المشروع</span>
        </h2>

        <!-- Project Titles -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            <div>
                <div class="flex items-center justify-between mb-1.5">
                    <label class="block text-xs font-bold text-slate-700" for="title_ar">
                        اسم / عنوان المشروع (بالعربي) <span class="text-rose-500">*</span>
                    </label>
                    <button type="button" onclick="autoTranslate('title_ar', 'title_en', 'ar', 'en', this)" class="text-[11px] font-bold text-wood-600 hover:text-wood-700 inline-flex items-center gap-1">
                        <i class="fa-solid fa-language"></i> {{ __('admin.translate_btn') }}
                    </button>
                </div>
                <input type="text" id="title_ar" name="title_ar" value="{{ old('title_ar') }}" required
                    class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-3 text-sm font-semibold text-slate-900 focus:bg-white focus:outline-none focus:border-wood-500 focus:ring-2 focus:ring-wood-500/20 transition"
                    placeholder="مثال: تنفيذ ديكورات خشبية لفيلا عصرية - حي النرجس">
            </div>

            <div>
                <div class="flex items-center justify-between mb-1.5">
                    <label class="block text-xs font-bold text-slate-700" for="title_en">
                        اسم المشروع بالإنجليزي (اختياري)
                    </label>
                    <button type="button" onclick="autoTranslate('title_en', 'title_ar', 'en', 'ar', this)" class="text-[11px] font-bold text-wood-600 hover:text-wood-700 inline-flex items-center gap-1">
                        <i class="fa-solid fa-language"></i> {{ __('admin.translate_btn') }}
                    </button>
                </div>
                <input type="text" id="title_en" name="title_en" value="{{ old('title_en') }}"
                    class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-3 text-sm text-slate-800 focus:bg-white focus:outline-none focus:border-wood-500 focus:ring-2 focus:ring-wood-500/20 transition"
                    placeholder="e.g. Modern Villa Woodwork - Al Narjis District">
            </div>
        </div>

        <!-- Linked Service & Client Name in Essential Section -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-5 pt-2">
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1.5" for="service_id">
                    الخدمة / القسم المرتبط بهذا المشروع <span class="text-xs text-wood-600 font-normal">(لعرض الصور في صفحة الخدمة)</span>
                </label>
                <select name="service_id" id="service_id" class="select2 w-full">
                    <option value="">بدون ربط بقسم محدد (عام)</option>
                    @foreach($services as $s)
                        <option value="{{ $s->id }}" {{ old('service_id') == $s->id ? 'selected' : '' }}>
                            {{ $s->title_ar }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1.5" for="client_name">
                    اسم العميل / الجهة (اختياري)
                </label>
                <input type="text" id="client_name" name="client_name" value="{{ old('client_name') }}"
                    class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 text-xs text-slate-800 focus:bg-white focus:outline-none focus:border-wood-500 transition"
                    placeholder="مثال: فيلا خاصة / مكاتب شركة...">
            </div>
        </div>

        <!-- Photos Upload Section -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 pt-2">
            <!-- Multiple Gallery Images (Main Focus) -->
            <div class="p-5 bg-wood-50/40 rounded-2xl border-2 border-dashed border-wood-300 hover:border-wood-500 transition text-center space-y-3">
                <div class="w-12 h-12 rounded-full bg-wood-100 text-wood-700 flex items-center justify-center mx-auto text-xl">
                    <i class="fa-solid fa-images"></i>
                </div>
                <div>
                    <h4 class="text-sm font-bold text-slate-800">ألبوم صور المشروع (متعدد)</h4>
                    <p class="text-xs text-slate-500 mt-1">اختر صورة أو عدة صور دفعة واحدة لعرضها في المعرض</p>
                </div>
                <input type="file" name="gallery_images[]" id="gallery_images" accept="image/*" multiple
                    class="w-full text-xs text-slate-500 file:mr-4 file:py-2.5 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-wood-600 file:text-white hover:file:bg-wood-700 cursor-pointer">
                <p class="text-[11px] text-wood-700 font-medium">ملاحظة: سيتم اعتماد أول صورة كصورة رئيسية تلقائياً إذا لم تحدد غلافاً منفصلاً.</p>
            </div>

            <!-- Optional Custom Cover Image -->
            <div class="p-5 bg-slate-50 rounded-2xl border border-slate-200 space-y-3">
                <div class="flex items-center gap-2">
                    <i class="fa-solid fa-image text-slate-600"></i>
                    <h4 class="text-sm font-bold text-slate-800">صورة الغلاف الرئيسية (اختياري)</h4>
                </div>
                <p class="text-xs text-slate-500">إذا أردت تخصيص صورة غلاف مستقلة ومختلفة عن ألبوم الصور.</p>
                <input type="file" name="main_image" id="main_image" accept="image/*"
                    class="w-full text-xs text-slate-500 file:mr-4 file:py-2.5 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-slate-200 file:text-slate-800 hover:file:bg-slate-300 cursor-pointer">
            </div>
        </div>

        <!-- Image Alt Text (SEO) -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-5 pt-2 border-t border-slate-100">
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1.5" for="image_alt_ar">
                    وصف الصورة لمحركات البحث Alt (بالعربي - اختياري)
                </label>
                <input type="text" id="image_alt_ar" name="image_alt_ar" value="{{ old('image_alt_ar') }}"
                    class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 text-xs text-slate-800 focus:bg-white focus:outline-none focus:border-wood-500 transition"
                    placeholder="يُستخدم اسم المشروع تلقائياً إذا تُرك فارغاً">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1.5" for="image_alt_en">
                    وصف الصورة لمحركات البحث Alt (بالإنجليزي - اختياري)
                </label>
                <input type="text" id="image_alt_en" name="image_alt_en" value="{{ old('image_alt_en') }}"
                    class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 text-xs text-slate-800 focus:bg-white focus:outline-none focus:border-wood-500 transition"
                    placeholder="Uses project title automatically if left empty">
            </div>
        </div>

        <!-- Quick Toggles -->
        <div class="flex flex-wrap items-center gap-6 pt-3 border-t border-slate-100">
            <label class="flex items-center gap-2.5 cursor-pointer select-none">
                <input type="checkbox" name="is_active" value="1" {{ old('is_active', true) ? 'checked' : '' }}
                    class="w-4 h-4 rounded text-wood-600 focus:ring-wood-500 border-slate-300">
                <span class="text-xs font-bold text-slate-800">تفعيل ونشر المشروع في المعرض</span>
            </label>

            <label class="flex items-center gap-2.5 cursor-pointer select-none">
                <input type="checkbox" name="is_featured" value="1" {{ old('is_featured', true) ? 'checked' : '' }}
                    class="w-4 h-4 rounded text-wood-600 focus:ring-wood-500 border-slate-300">
                <span class="text-xs font-bold text-amber-700">⭐ إبراز المشروع في الصفحة الرئيسية</span>
            </label>
        </div>
    </div>

    <!-- Optional Detailed Specifications (Toggleable) -->
    <div id="detailedFieldsContainer" class="hidden space-y-6">
        <div class="bg-white rounded-2xl p-6 sm:p-8 border border-slate-200/80 shadow-xs space-y-6">
            <h2 class="text-base font-bold text-slate-800 border-b border-slate-100 pb-3 flex items-center gap-2">
                <i class="fa-solid fa-list-check text-wood-600"></i>
                <span>مواصفات وتفاصيل إضافية للمشروع (اختياري)</span>
            </h2>

            <!-- Location & Completion Date & Video URL -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                <!-- Location -->
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1.5" for="location">
                        موقع المشروع (المدينة / الحي)
                    </label>
                    <input type="text" id="location" name="location" value="{{ old('location') }}"
                        class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 text-xs text-slate-800 focus:bg-white focus:outline-none focus:border-wood-500 transition"
                        placeholder="مثال: الرياض، حي الملقا">
                </div>

                <!-- Completion Date -->
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1.5" for="completion_date">
                        تاريخ الإنجاز والتسليم
                    </label>
                    <input type="date" id="completion_date" name="completion_date" value="{{ old('completion_date') }}"
                        class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 text-xs text-slate-800 focus:bg-white focus:outline-none focus:border-wood-500 transition">
                </div>

                <!-- Video URL -->
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1.5" for="video_url">
                        رابط فيديو للمشروع (YouTube / Vimeo)
                    </label>
                    <input type="url" id="video_url" name="video_url" value="{{ old('video_url') }}"
                        class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 text-xs text-slate-800 focus:bg-white focus:outline-none focus:border-wood-500 transition"
                        placeholder="https://youtube.com/watch?v=...">
                </div>
            </div>

            <!-- Descriptions AR & EN -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div>
                    <div class="flex items-center justify-between mb-1.5">
                        <label class="block text-xs font-semibold text-slate-700" for="description_ar">
                            تفاصيل ووصف المشروع (بالعربي)
                        </label>
                        <button type="button" onclick="autoTranslate('description_ar', 'description_en', 'ar', 'en', this)" class="text-[11px] font-bold text-wood-600 hover:text-wood-700 inline-flex items-center gap-1">
                            <i class="fa-solid fa-language"></i> {{ __('admin.translate_btn') }}
                        </button>
                    </div>
                    <textarea id="description_ar" name="description_ar" rows="3"
                        class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 text-sm text-slate-800 focus:bg-white focus:outline-none focus:border-wood-500 transition"
                        placeholder="اكتب وصفاً معمارياً للمشروع والمواد المستخدمة...">{{ old('description_ar') }}</textarea>
                </div>

                <div>
                    <div class="flex items-center justify-between mb-1.5">
                        <label class="block text-xs font-semibold text-slate-700" for="description_en">
                            تفاصيل ووصف المشروع (بالإنجليزي)
                        </label>
                        <button type="button" onclick="autoTranslate('description_en', 'description_ar', 'en', 'ar', this)" class="text-[11px] font-bold text-wood-600 hover:text-wood-700 inline-flex items-center gap-1">
                            <i class="fa-solid fa-language"></i> {{ __('admin.translate_btn') }}
                        </button>
                    </div>
                    <textarea id="description_en" name="description_en" rows="3"
                        class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 text-sm text-slate-800 focus:bg-white focus:outline-none focus:border-wood-500 transition"
                        placeholder="Detailed project description...">{{ old('description_en') }}</textarea>
                </div>
            </div>

            <!-- PDF Documents Upload -->
            <div class="space-y-2 pt-2 border-t border-slate-100">
                <label class="block text-xs font-semibold text-slate-700">
                    ملفات PDF / مخططات هندسية وكتالوجات (اختياري)
                </label>
                <input type="file" name="pdf_documents[]" accept=".pdf" multiple class="w-full text-xs text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-wood-100 file:text-wood-800 hover:file:bg-wood-200 cursor-pointer">
                <p class="text-[11px] text-slate-400">ملفات PDF قابلة للتحميل من قِبل الزوار</p>
            </div>
        </div>
    </div>

    <!-- Actions Footer -->
    <div class="flex items-center justify-end gap-3 pt-2">
        <a href="{{ route('admin.portfolios.index') }}" class="px-6 py-3 rounded-xl border border-slate-300 text-slate-700 text-xs font-bold hover:bg-slate-100 transition">
            {{ __('admin.cancel') }}
        </a>
        <button type="submit" class="px-8 py-3 rounded-xl bg-wood-600 hover:bg-wood-700 text-white text-xs font-bold shadow-lg shadow-wood-600/30 transition flex items-center gap-2">
            <i class="fa-solid fa-floppy-disk"></i>
            <span>حفظ ونشر المشروع</span>
        </button>
    </div>
</form>
@endsection

@push('scripts')
<script>
    function toggleDetailedFields() {
        const container = document.getElementById('detailedFieldsContainer');
        const btnText = document.getElementById('toggleDetailsText');
        if (container.classList.contains('hidden')) {
            container.classList.remove('hidden');
            btnText.textContent = 'إخفاء الحقول والمواصفات التفصيلية';
        } else {
            container.classList.add('hidden');
            btnText.textContent = 'إظهار الحقول والمواصفات التفصيلية';
        }
    }
</script>
@endpush
