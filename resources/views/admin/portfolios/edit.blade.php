@extends('admin.layouts.master')

@section('title', 'تعديل المشروع')

@section('page_icon')
    <i class="fa-solid fa-pen-to-square text-wood-600"></i>
@endsection

@section('page_title', 'تعديل المشروع: ' . $portfolio->title_ar)
@section('page_subtitle', 'تحديث بيانات المشروع ومعرض الصور والملفات الهندسية المرفقة')

@section('page_actions')
    <a href="{{ route('admin.portfolios.index') }}" class="inline-flex items-center gap-2 px-4 py-2.5 bg-slate-200 hover:bg-slate-300 text-slate-700 text-xs font-bold rounded-xl transition">
        <i class="fa-solid fa-arrow-right"></i>
        <span>معرض الأعمال</span>
    </a>
@endsection

@section('content')
<form method="POST" action="{{ route('admin.portfolios.update', $portfolio->id) }}" enctype="multipart/form-data" class="space-y-6" id="portfolioForm">
    @csrf
    @method('PUT')

    <!-- Quick Mode Banner & Controls -->
    <div class="bg-gradient-to-r from-wood-50 via-amber-50/50 to-white rounded-2xl p-5 border border-wood-200/80 shadow-xs flex flex-wrap items-center justify-between gap-4">
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 rounded-xl bg-wood-600 text-white flex items-center justify-center text-lg shadow-sm">
                <i class="fa-solid fa-bolt"></i>
            </div>
            <div>
                <h3 class="text-sm font-bold text-slate-900">نمط التعديل السريع كمعرض صور (Quick Gallery Mode)</h3>
                <p class="text-xs text-slate-600">يمكنك تعديل اسم المشروع، ربطه بالخدمة، ورفع/حذف الصور فوراً.</p>
            </div>
        </div>

        <button type="button" onclick="toggleDetailedFields()" id="toggleDetailsBtn" class="px-4 py-2 bg-white hover:bg-slate-50 border border-slate-200 rounded-xl text-xs font-bold text-slate-700 shadow-xs transition flex items-center gap-2">
            <i class="fa-solid fa-sliders text-wood-600"></i>
            <span id="toggleDetailsText">{{ ($portfolio->description_ar || $portfolio->video_url || $portfolio->pdfs->count() > 0) ? 'إخفاء الحقول والمواصفات التفصيلية' : 'إظهار الحقول والمواصفات التفصيلية' }}</span>
        </button>
    </div>

    <!-- Essential Info Card: Name, Service & Photos -->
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
                <input type="text" id="title_ar" name="title_ar" value="{{ old('title_ar', $portfolio->title_ar) }}" required
                    class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-3 text-sm font-semibold text-slate-900 focus:bg-white focus:outline-none focus:border-wood-500 focus:ring-2 focus:ring-wood-500/20 transition"
                    placeholder="مثال: تنفيذ ديكورات خشبية لغرفة نوم فاخرة">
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
                <input type="text" id="title_en" name="title_en" value="{{ old('title_en', $portfolio->title_en) }}"
                    class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-3 text-sm text-slate-800 focus:bg-white focus:outline-none focus:border-wood-500 focus:ring-2 focus:ring-wood-500/20 transition"
                    placeholder="e.g. Luxury Custom Bedroom Woodwork">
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
                        <option value="{{ $s->id }}" {{ old('service_id', $portfolio->service_id) == $s->id ? 'selected' : '' }}>
                            {{ $s->title_ar }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1.5" for="client_name">
                    اسم العميل / الجهة (اختياري)
                </label>
                <input type="text" id="client_name" name="client_name" value="{{ old('client_name', $portfolio->client_name) }}"
                    class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 text-xs text-slate-800 focus:bg-white focus:outline-none focus:border-wood-500 transition"
                    placeholder="مثال: فيلا خاصة / مكاتب شركة...">
            </div>
        </div>

        <!-- Existing Gallery Images -->
        @if($portfolio->images->count() > 0)
            <div class="space-y-3 pt-3 border-t border-slate-100">
                <div class="flex items-center justify-between">
                    <label class="block text-xs font-bold text-slate-800 flex items-center gap-1.5">
                        <i class="fa-solid fa-images text-wood-600"></i>
                        <span>صور ألبوم المشروع الحالية ({{ $portfolio->images->count() }})</span>
                    </label>
                    <span class="text-[11px] text-slate-400">انقر على أيقونة الحذف لإزالة الصورة من المشروع</span>
                </div>
                <div class="grid grid-cols-2 sm:grid-cols-4 md:grid-cols-6 lg:grid-cols-8 gap-3">
                    @foreach($portfolio->images as $img)
                        <div class="relative group rounded-xl overflow-hidden aspect-square border border-slate-200 bg-slate-100 shadow-xs">
                            <img src="{{ storage_asset($img->file_path) }}" class="w-full h-full object-cover">
                            <button type="button" onclick="deleteAttachment({{ $img->id }})" class="absolute top-1 right-1 w-7 h-7 bg-rose-600 hover:bg-rose-700 text-white rounded-lg opacity-90 group-hover:opacity-100 transition flex items-center justify-center text-xs shadow-md cursor-pointer" title="حذف الصورة">
                                <i class="fa-solid fa-trash-can"></i>
                            </button>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

        <!-- Photos Upload Section -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 pt-2">
            <!-- Multiple Gallery Images (Main Focus) -->
            <div class="p-5 bg-wood-50/40 rounded-2xl border-2 border-dashed border-wood-300 hover:border-wood-500 transition text-center space-y-3">
                <div class="w-12 h-12 rounded-full bg-wood-100 text-wood-700 flex items-center justify-center mx-auto text-xl">
                    <i class="fa-solid fa-cloud-arrow-up"></i>
                </div>
                <div>
                    <h4 class="text-sm font-bold text-slate-800">إضافة صور جديدة للألبوم</h4>
                    <p class="text-xs text-slate-500 mt-1">اختر صورة أو عدة صور لإضافتها لألبوم المشروع</p>
                </div>
                <input type="file" name="gallery_images[]" id="gallery_images" accept="image/*" multiple
                    class="w-full text-xs text-slate-500 file:mr-4 file:py-2.5 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-wood-600 file:text-white hover:file:bg-wood-700 cursor-pointer">
            </div>

            <!-- Cover Image Replacement -->
            <div class="p-5 bg-slate-50 rounded-2xl border border-slate-200 space-y-3">
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-2">
                        <i class="fa-solid fa-image text-slate-600"></i>
                        <h4 class="text-sm font-bold text-slate-800">صورة الغلاف الحالية والبديلة</h4>
                    </div>
                    @if($portfolio->main_image)
                        <span class="text-[10px] font-bold text-wood-700 bg-wood-100 px-2 py-0.5 rounded-md">غلاف مخصص</span>
                    @endif
                </div>
                
                <div class="flex items-center gap-4">
                    <img src="{{ $portfolio->main_image_url }}" class="w-16 h-16 rounded-xl object-cover ring-1 ring-slate-200 shadow-xs shrink-0">
                    <div class="space-y-1 w-full">
                        <input type="file" name="main_image" id="main_image" accept="image/*"
                            class="w-full text-xs text-slate-500 file:mr-4 file:py-2 file:px-3 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-slate-200 file:text-slate-800 hover:file:bg-slate-300 cursor-pointer">
                        <p class="text-[10px] text-slate-400">اختر صورة جديدة إذا رغبت في استبدال الغلاف.</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Image Alt Text (SEO) -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-5 pt-2 border-t border-slate-100">
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1.5" for="image_alt_ar">
                    وصف الصورة لمحركات البحث Alt (بالعربي - اختياري)
                </label>
                <input type="text" id="image_alt_ar" name="image_alt_ar" value="{{ old('image_alt_ar', $portfolio->image_alt_ar) }}"
                    class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 text-xs text-slate-800 focus:bg-white focus:outline-none focus:border-wood-500 transition"
                    placeholder="يُستخدم اسم المشروع تلقائياً إذا تُرك فارغاً">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1.5" for="image_alt_en">
                    وصف الصورة لمحركات البحث Alt (بالإنجليزي - اختياري)
                </label>
                <input type="text" id="image_alt_en" name="image_alt_en" value="{{ old('image_alt_en', $portfolio->image_alt_en) }}"
                    class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 text-xs text-slate-800 focus:bg-white focus:outline-none focus:border-wood-500 transition"
                    placeholder="Uses project title automatically if left empty">
            </div>
        </div>

        <!-- Quick Toggles -->
        <div class="flex flex-wrap items-center gap-6 pt-3 border-t border-slate-100">
            <label class="flex items-center gap-2.5 cursor-pointer select-none">
                <input type="checkbox" name="is_active" value="1" {{ old('is_active', $portfolio->is_active) ? 'checked' : '' }}
                    class="w-4 h-4 rounded text-wood-600 focus:ring-wood-500 border-slate-300">
                <span class="text-xs font-bold text-slate-800">تفعيل ونشر المشروع في المعرض</span>
            </label>

            <label class="flex items-center gap-2.5 cursor-pointer select-none">
                <input type="checkbox" name="is_featured" value="1" {{ old('is_featured', $portfolio->is_featured) ? 'checked' : '' }}
                    class="w-4 h-4 rounded text-wood-600 focus:ring-wood-500 border-slate-300">
                <span class="text-xs font-bold text-amber-700">⭐ إبراز المشروع في الصفحة الرئيسية</span>
            </label>
        </div>
    </div>

    <!-- Optional Detailed Specifications (Toggleable) -->
    <div id="detailedFieldsContainer" class="{{ ($portfolio->description_ar || $portfolio->video_url || $portfolio->pdfs->count() > 0) ? '' : 'hidden' }} space-y-6">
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
                    <input type="text" id="location" name="location" value="{{ old('location', $portfolio->location) }}"
                        class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 text-xs text-slate-800 focus:bg-white focus:outline-none focus:border-wood-500 transition"
                        placeholder="مثال: الرياض، حي الملقا">
                </div>

                <!-- Completion Date -->
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1.5" for="completion_date">
                        تاريخ الإنجاز والتسليم
                    </label>
                    <input type="date" id="completion_date" name="completion_date" value="{{ old('completion_date', $portfolio->completion_date?->format('Y-m-d')) }}"
                        class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 text-xs text-slate-800 focus:bg-white focus:outline-none focus:border-wood-500 transition">
                </div>

                <!-- Video URL -->
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1.5" for="video_url">
                        رابط فيديو للمشروع (YouTube / Vimeo)
                    </label>
                    <input type="url" id="video_url" name="video_url" value="{{ old('video_url', $portfolio->video_url) }}"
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
                        placeholder="اكتب نبذة عن تفاصيل الخشب المستخدم، آلية العمل، وتشطيبات الديكور...">{{ old('description_ar', $portfolio->description_ar) }}</textarea>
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
                        placeholder="Write brief description about materials and craftsmanship...">{{ old('description_en', $portfolio->description_en) }}</textarea>
                </div>
            </div>

            <!-- Existing PDFs List -->
            @if($portfolio->pdfs->count() > 0)
                <div class="space-y-3 pt-4 border-t border-slate-100">
                    <label class="block text-xs font-bold text-slate-800 flex items-center gap-2">
                        <i class="fa-solid fa-file-pdf text-red-500"></i>
                        <span>ملفات الـ PDF المرفقة حالياً ({{ $portfolio->pdfs->count() }})</span>
                    </label>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        @foreach($portfolio->pdfs as $pdf)
                            <div class="flex items-center justify-between p-3 rounded-xl border border-slate-200 bg-slate-50">
                                <a href="{{ storage_asset($pdf->file_path) }}" target="_blank" class="flex items-center gap-2 text-xs font-bold text-slate-800 hover:text-wood-600 truncate">
                                    <i class="fa-solid fa-file-pdf text-red-500 text-lg"></i>
                                    <span class="truncate">{{ $pdf->file_name ?: 'وثيقة PDF' }}</span>
                                </a>
                                <button type="button" onclick="deleteAttachment({{ $pdf->id }})" class="p-1.5 rounded-lg text-rose-500 hover:bg-rose-100 transition cursor-pointer" title="حذف الملف">
                                    <i class="fa-solid fa-trash-can text-xs"></i>
                                </button>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

            <!-- Add More PDFs -->
            <div class="pt-4 border-t border-slate-100 space-y-2">
                <label class="block text-xs font-semibold text-slate-700">
                    إضافة ملفات PDF أو مخططات هندسية جديدة
                </label>
                <input type="file" name="pdf_documents[]" id="pdf_documents" accept=".pdf" multiple
                    class="w-full text-xs text-slate-500 file:mr-4 file:py-2.5 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-slate-200 file:text-slate-800 hover:file:bg-slate-300 cursor-pointer">
            </div>
        </div>
    </div>

    <!-- Actions -->
    <div class="flex items-center justify-end gap-3">
        <a href="{{ route('admin.portfolios.index') }}" class="px-6 py-2.5 rounded-xl border border-slate-300 text-slate-700 text-xs font-bold hover:bg-slate-100 transition">
            {{ __('admin.cancel') }}
        </a>
        <button type="submit" class="px-8 py-2.5 rounded-xl bg-wood-600 hover:bg-wood-700 text-white text-xs font-bold shadow-lg shadow-wood-600/30 transition flex items-center gap-2">
            <i class="fa-solid fa-floppy-disk"></i>
            <span>حفظ التعديلات</span>
        </button>
    </div>
</form>

<!-- Hidden form for deleting attachments -->
<form id="deleteAttachmentForm" method="POST" action="" class="hidden">
    @csrf
    @method('DELETE')
</form>
@endsection

@push('scripts')
<script>
    function toggleDetailedFields() {
        const container = document.getElementById('detailedFieldsContainer');
        const text = document.getElementById('toggleDetailsText');
        if (container.classList.contains('hidden')) {
            container.classList.remove('hidden');
            text.textContent = 'إخفاء الحقول والمواصفات التفصيلية';
        } else {
            container.classList.add('hidden');
            text.textContent = 'إظهار الحقول والمواصفات التفصيلية';
        }
    }

    function deleteAttachment(id) {
        window.confirmAction({
            title: "{{ __('admin.confirm_delete') }}",
            text: "هل أنت متأكد من حذف هذا المرفق نهائياً من المشروع؟",
            icon: 'warning',
            confirmText: "{{ __('admin.yes_delete') }}",
            cancelText: "{{ __('admin.cancel') }}",
            onConfirm: function() {
                const form = document.getElementById('deleteAttachmentForm');
                form.action = "{{ url('admin/portfolios/attachments') }}/" + id;
                form.submit();
            }
        });
    }
</script>
@endpush
