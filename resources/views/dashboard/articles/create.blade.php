@extends('layouts.dashboard.master', ['title' => 'Tambah Artikel'])

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Tambah Artikel Baru</h5>
                    <a href="{{ route('dashboard.articles.index') }}" class="btn btn-outline-secondary">
                        <i class="bx bx-arrow-back me-2"></i>Kembali
                    </a>
                </div>

                <form action="{{ route('dashboard.articles.store') }}" method="POST" enctype="multipart/form-data" id="articleForm">
                    @csrf
                    <div class="card-body">
                        <div class="row">
                            <!-- Main Content -->
                            <div class="col-lg-8">
                                <!-- Title -->
                                <div class="mb-3">
                                    <label for="title" class="form-label">Judul Artikel <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control @error('title') is-invalid @enderror"
                                           id="title" name="title" value="{{ old('title') }}"
                                           placeholder="Masukkan judul artikel tentang fitness, gym, atau kesehatan...">
                                    @error('title')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Slug -->
                                <div class="mb-3">
                                    <label for="slug" class="form-label">Slug (URL)</label>
                                    <div class="input-group">
                                        <span class="input-group-text">{{ url('/artikel') }}/</span>
                                        <input type="text" class="form-control @error('slug') is-invalid @enderror"
                                               id="slug" name="slug" value="{{ old('slug') }}"
                                               placeholder="slug-artikel">
                                    </div>
                                    <small class="text-muted">Kosongkan untuk generate otomatis dari judul</small>
                                    @error('slug')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Excerpt -->
                                <div class="mb-3">
                                    <label for="excerpt" class="form-label">Ringkasan</label>
                                    <textarea class="form-control @error('excerpt') is-invalid @enderror"
                                              id="excerpt" name="excerpt" rows="3"
                                              placeholder="Ringkasan singkat artikel untuk SEO dan preview...">{{ old('excerpt') }}</textarea>
                                    <small class="text-muted">Kosongkan untuk generate otomatis dari konten (Direkomendasikan untuk SEO)</small>
                                    @error('excerpt')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Content -->
                                <div class="mb-3">
                                    <label for="content" class="form-label">Konten Artikel <span class="text-danger">*</span></label>
                                    <textarea class="form-control @error('content') is-invalid @enderror"
                                              id="summernote" name="content">{{ old('content') }}</textarea>
                                    @error('content')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <small class="text-muted mt-2 d-block">
                                        💡 Tips SEO: Gunakan kata kunci seperti "gym", "fitness", "olahraga", "kesehatan", "GymFit Pro" dalam artikel
                                    </small>
                                </div>
                            </div>

                            <!-- Sidebar -->
                            <div class="col-lg-4">
                                <!-- Status -->
                                <div class="card mb-4">
                                    <div class="card-header">
                                        <h6 class="mb-0">Status Artikel</h6>
                                    </div>
                                    <div class="card-body">
                                        <div class="form-check form-switch">
                                            <input class="form-check-input" type="checkbox" id="is_active" name="is_active" value="1" {{ old('is_active', true) ? 'checked' : '' }}>
                                            <label class="form-check-label" for="is_active">
                                                Aktif (Tampil di Website)
                                            </label>
                                        </div>
                                        <small class="text-muted">Artikel yang aktif akan langsung muncul di website</small>
                                    </div>
                                </div>

                                <!-- Featured Image -->
                                <div class="card mb-4">
                                    <div class="card-header">
                                        <h6 class="mb-0">Gambar Unggulan</h6>
                                    </div>
                                    <div class="card-body">
                                        <div class="mb-3">
                                            <input type="file" class="form-control @error('featured_image') is-invalid @enderror"
                                                   id="featured_image" name="featured_image" accept="image/*">
                                            <small class="text-muted">Format: JPG, PNG, GIF, WebP. Maksimal 5MB. Ukuran ideal: 1200x630px</small>
                                            @error('featured_image')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <!-- Image Preview -->
                                        <div id="imagePreview" style="display: none;">
                                            <img id="previewImg" src="" alt="Preview"
                                                 class="img-fluid rounded" style="max-height: 200px;">
                                            <button type="button" class="btn btn-sm btn-outline-danger mt-2"
                                                    onclick="removeImagePreview()">
                                                <i class="bx bx-trash"></i> Hapus
                                            </button>
                                        </div>
                                    </div>
                                </div>

                                <!-- SEO Settings -->
                                <div class="card mb-4">
                                    <div class="card-header d-flex justify-content-between align-items-center">
                                        <h6 class="mb-0">SEO Optimization</h6>
                                        <button type="button" class="btn btn-sm btn-outline-primary"
                                                id="generateSEO">
                                            <i class="bx bx-magic-wand"></i> Auto Generate
                                        </button>
                                    </div>
                                    <div class="card-body">
                                        <!-- Meta Title -->
                                        <div class="mb-3">
                                            <label for="meta_title" class="form-label">Meta Title</label>
                                            <input type="text" class="form-control @error('meta_title') is-invalid @enderror"
                                                   id="meta_title" name="meta_title" value="{{ old('meta_title') }}"
                                                   maxlength="60" placeholder="Judul untuk Google Search...">
                                            <div class="form-text">
                                                <span id="metaTitleCount">0</span>/60 karakter
                                                <div class="progress mt-1" style="height: 3px;">
                                                    <div class="progress-bar" role="progressbar" style="width: 0%"></div>
                                                </div>
                                            </div>
                                            @error('meta_title')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <!-- Meta Description -->
                                        <div class="mb-3">
                                            <label for="meta_description" class="form-label">Meta Description</label>
                                            <textarea class="form-control @error('meta_description') is-invalid @enderror"
                                                      id="meta_description" name="meta_description" rows="3"
                                                      maxlength="160" placeholder="Deskripsi artikel untuk Google Search...">{{ old('meta_description') }}</textarea>
                                            <div class="form-text">
                                                <span id="metaDescCount">0</span>/160 karakter
                                                <div class="progress mt-1" style="height: 3px;">
                                                    <div class="progress-bar" role="progressbar" style="width: 0%"></div>
                                                </div>
                                            </div>
                                            @error('meta_description')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <!-- Keywords -->
                                        <div class="mb-3">
                                            <label for="meta_keywords" class="form-label">Keywords SEO</label>
                                            <input type="text" class="form-control @error('meta_keywords') is-invalid @enderror"
                                                   id="meta_keywords" name="meta_keywords" value="{{ old('meta_keywords') }}"
                                                   placeholder="gym, fitness, olahraga, sehat">
                                            <small class="text-muted">Pisahkan dengan koma. Contoh: gym tangerang, fitness center, personal trainer</small>
                                            @error('meta_keywords')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <!-- SEO Tips -->
                                        <div class="alert alert-info mt-3">
                                            <small>
                                                <strong>💡 Tips SEO:</strong><br>
                                                • Gunakan kata kunci utama di judul<br>
                                                • Sertakan "GymFit Pro" dan lokasi "Tangerang"<br>
                                                • Fokus pada topik fitness dan kesehatan<br>
                                                • Buat konten minimal 300 kata
                                            </small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Footer Actions -->
                    <div class="card-footer">
                        <div class="d-flex justify-content-between">
                            <a href="{{ route('dashboard.articles.index') }}" class="btn btn-outline-secondary">
                                <i class="bx bx-x me-2"></i>Batal
                            </a>
                            <div>
                                <button type="submit" name="is_active" value="0" class="btn btn-outline-warning me-2">
                                    <i class="bx bx-save me-2"></i>Simpan sebagai Tidak Aktif
                                </button>
                                <button type="submit" name="is_active" value="1" class="btn btn-primary">
                                    <i class="bx bx-check me-2"></i>Simpan & Aktifkan
                                </button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@section('js')
<script>
$(document).ready(function() {
    // Initialize Summernote
    $('#summernote').summernote({
        height: 400,
        placeholder: 'Tulis konten artikel tentang fitness, gym, kesehatan, atau tips olahraga...',
        toolbar: [
            ['style', ['style']],
            ['font', ['bold', 'underline', 'clear']],
            ['fontname', ['fontname']],
            ['color', ['color']],
            ['para', ['ul', 'ol', 'paragraph']],
            ['table', ['table']],
            ['insert', ['link', 'picture', 'video']],
            ['view', ['fullscreen', 'codeview', 'help']]
        ],
        callbacks: {
            onImageUpload: function(files) {
                uploadImage(files[0]);
            }
        }
    });

    // Auto generate slug from title
    $('#title').on('input', function() {
        const title = $(this).val();
        const slug = generateSlug(title);
        $('#slug').val(slug);

        // Auto fill meta title if empty
        if ($('#meta_title').val() === '') {
            $('#meta_title').val(title);
            updateMetaTitleCount();
        }
    });

    // Generate slug function
    function generateSlug(text) {
        return text
            .toLowerCase()
            .replace(/[^\w\s-]/g, '')
            .replace(/[\s_-]+/g, '-')
            .replace(/^-+|-+$/g, '');
    }

    // Image preview
    $('#featured_image').change(function() {
        const file = this.files[0];
        if (file) {
            // Validate file size (5MB)
            if (file.size > 5 * 1024 * 1024) {
                alert('Ukuran file terlalu besar! Maksimal 5MB.');
                $(this).val('');
                return;
            }

            const reader = new FileReader();
            reader.onload = function(e) {
                $('#previewImg').attr('src', e.target.result);
                $('#imagePreview').show();
            };
            reader.readAsDataURL(file);
        }
    });

    // Remove image preview
    window.removeImagePreview = function() {
        $('#featured_image').val('');
        $('#imagePreview').hide();
    };

    // Character counters with progress bars
    $('#meta_title').on('input', updateMetaTitleCount);
    $('#meta_description').on('input', updateMetaDescCount);

    function updateMetaTitleCount() {
        const count = $('#meta_title').val().length;
        const percentage = (count / 60) * 100;
        $('#metaTitleCount').text(count);

        const progressBar = $('#metaTitleCount').siblings('.progress').find('.progress-bar');
        progressBar.css('width', percentage + '%');

        if (count > 60) {
            $('#metaTitleCount').addClass('text-danger');
            progressBar.removeClass('bg-success bg-warning').addClass('bg-danger');
        } else if (count > 50) {
            $('#metaTitleCount').removeClass('text-danger').addClass('text-warning');
            progressBar.removeClass('bg-success bg-danger').addClass('bg-warning');
        } else {
            $('#metaTitleCount').removeClass('text-danger text-warning');
            progressBar.removeClass('bg-warning bg-danger').addClass('bg-success');
        }
    }

    function updateMetaDescCount() {
        const count = $('#meta_description').val().length;
        const percentage = (count / 160) * 100;
        $('#metaDescCount').text(count);

        const progressBar = $('#metaDescCount').siblings('.progress').find('.progress-bar');
        progressBar.css('width', percentage + '%');

        if (count > 160) {
            $('#metaDescCount').addClass('text-danger');
            progressBar.removeClass('bg-success bg-warning').addClass('bg-danger');
        } else if (count > 140) {
            $('#metaDescCount').removeClass('text-danger').addClass('text-warning');
            progressBar.removeClass('bg-success bg-danger').addClass('bg-warning');
        } else {
            $('#metaDescCount').removeClass('text-danger text-warning');
            progressBar.removeClass('bg-warning bg-danger').addClass('bg-success');
        }
    }

    // Auto generate SEO with fitness focus
    $('#generateSEO').click(function() {
        const title = $('#title').val();
        const content = $('#summernote').summernote('code');

        if (!title) {
            alert('Masukkan judul terlebih dahulu');
            return;
        }

        // Generate optimized meta title with GymFit Pro branding
        if ($('#meta_title').val() === '') {
            let metaTitle = title;
            if (!metaTitle.toLowerCase().includes('gymfit pro')) {
                metaTitle += ' - GymFit Pro Fitness Center';
            }
            if (metaTitle.length > 60) {
                metaTitle = title.substring(0, 40) + ' - GymFit Pro';
            }
            $('#meta_title').val(metaTitle);
        }

        // Generate SEO-optimized meta description
        if ($('#meta_description').val() === '' && content) {
            let textContent = $('<div>').html(content).text();
            let metaDesc = textContent.substring(0, 130);
            metaDesc += ' - GymFit Pro Fitness Center Tangerang';
            if (metaDesc.length > 160) {
                metaDesc = textContent.substring(0, 100) + ' | GymFit Pro';
            }
            $('#meta_description').val(metaDesc);
        }

        // Generate fitness-focused keywords
        if ($('#meta_keywords').val() === '') {
            const keywords = generateFitnessKeywords(title + ' ' + content);
            $('#meta_keywords').val(keywords);
        }

        updateMetaTitleCount();
        updateMetaDescCount();
    });

    // Generate fitness-focused keywords
    function generateFitnessKeywords(text) {
        // Primary fitness keywords
        const primaryKeywords = ['gymfit pro', 'fitness center tangerang', 'gym terbaik'];

        // Extract relevant keywords from content
        const fitnessTerms = [
            'gym', 'fitness', 'workout', 'exercise', 'training', 'muscle', 'bodybuilding',
            'cardio', 'weight', 'strength', 'health', 'diet', 'nutrition', 'protein',
            'olahraga', 'latihan', 'kebugaran', 'sehat', 'tubuh', 'otot',
            'personal trainer', 'membership', 'yoga', 'zumba', 'spinning'
        ];

        const words = text.toLowerCase().match(/\b\w+\b/g) || [];
        const foundTerms = words.filter(word =>
            fitnessTerms.some(term => term.includes(word) || word.includes(term))
        );

        // Combine and deduplicate
        const allKeywords = [...primaryKeywords, ...foundTerms].slice(0, 15);
        return [...new Set(allKeywords)].join(', ');
    }

    // Upload image for summernote
    function uploadImage(file) {
        const formData = new FormData();
        formData.append('file', file);
        formData.append('_token', '{{ csrf_token() }}');

        $.ajax({
            url: '{{ route("dashboard.articles.upload-image") }}',
            method: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function(response) {
                if (response.success) {
                    $('#summernote').summernote('insertImage', response.url);
                }
            },
            error: function() {
                alert('Gagal mengupload gambar');
            }
        });
    }

    // Initialize counters
    updateMetaTitleCount();
    updateMetaDescCount();
});
</script>
@endsection
