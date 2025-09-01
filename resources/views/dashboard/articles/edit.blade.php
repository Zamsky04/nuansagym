@extends('layouts.dashboard.master', ['title' => 'Edit Artikel'])

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Edit Artikel</h5>
                    <div class="d-flex gap-2">
                        @if($article->isPublished())
                            <a href="{{ route('artikel.show', $article->slug) }}" target="_blank" class="btn btn-outline-info">
                                <i class="bx bx-link-external me-2"></i>Lihat
                            </a>
                        @endif
                        <a href="{{ route('dashboard.articles.index') }}" class="btn btn-outline-secondary">
                            <i class="bx bx-arrow-back me-2"></i>Kembali
                        </a>
                    </div>
                </div>

                <form action="{{ route('dashboard.articles.update', $article) }}" method="POST" enctype="multipart/form-data" id="articleForm">
                    @csrf
                    @method('PUT')
                    <div class="card-body">
                        <div class="row">
                            <!-- Main Content -->
                            <div class="col-lg-8">
                                <!-- Title -->
                                <div class="mb-3">
                                    <label for="title" class="form-label">Judul Artikel <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control @error('title') is-invalid @enderror"
                                           id="title" name="title" value="{{ old('title', $article->title) }}"
                                           placeholder="Masukkan judul artikel...">
                                    @error('title')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Slug -->
                                <div class="mb-3">
                                    <label for="slug" class="form-label">Slug</label>
                                    <div class="input-group">
                                        <span class="input-group-text">{{ url('/artikel') }}/</span>
                                        <input type="text" class="form-control @error('slug') is-invalid @enderror"
                                               id="slug" name="slug" value="{{ old('slug', $article->slug) }}"
                                               placeholder="slug-artikel">
                                    </div>
                                    @error('slug')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Excerpt -->
                                <div class="mb-3">
                                    <label for="excerpt" class="form-label">Ringkasan</label>
                                    <textarea class="form-control @error('excerpt') is-invalid @enderror"
                                              id="excerpt" name="excerpt" rows="3"
                                              placeholder="Ringkasan singkat artikel...">{{ old('excerpt', $article->excerpt) }}</textarea>
                                    @error('excerpt')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Content -->
                                <div class="mb-3">
                                    <label for="content" class="form-label">Konten Artikel <span class="text-danger">*</span></label>
                                    <textarea class="form-control @error('content') is-invalid @enderror"
                                              id="summernote" name="content">{{ old('content', $article->content) }}</textarea>
                                    @error('content')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <!-- Sidebar -->
                            <div class="col-lg-4">
                                <!-- Article Stats -->
                                <div class="card mb-4">
                                    <div class="card-header">
                                        <h6 class="mb-0">Statistik Artikel</h6>
                                    </div>
                                    <div class="card-body">
                                        <div class="d-flex justify-content-between mb-2">
                                            <span>Views:</span>
                                            <strong>{{ number_format($article->views) }}</strong>
                                        </div>
                                        <div class="d-flex justify-content-between mb-2">
                                            <span>Dibuat:</span>
                                            <small>{{ $article->created_at->format('d M Y') }}</small>
                                        </div>
                                        <div class="d-flex justify-content-between mb-2">
                                            <span>Diupdate:</span>
                                            <small>{{ $article->updated_at->format('d M Y') }}</small>
                                        </div>
                                        @if($article->published_at)
                                        <div class="d-flex justify-content-between">
                                            <span>Dipublikasi:</span>
                                            <small>{{ $article->published_at->format('d M Y') }}</small>
                                        </div>
                                        @endif
                                    </div>
                                </div>

                                <!-- Publish Settings -->
                                <div class="card mb-4">
                                    <div class="card-header">
                                        <h6 class="mb-0">Pengaturan Publish</h6>
                                    </div>
                                    <div class="card-body">
                                        <!-- Status -->
                                        <div class="mb-3">
                                            <label for="status" class="form-label">Status</label>
                                            <select class="form-control @error('status') is-invalid @enderror"
                                                    id="status" name="status">
                                                <option value="draft" {{ old('status', $article->status) === 'draft' ? 'selected' : '' }}>Draft</option>
                                                <option value="published" {{ old('status', $article->status) === 'published' ? 'selected' : '' }}>Dipublikasikan</option>
                                                <option value="archived" {{ old('status', $article->status) === 'archived' ? 'selected' : '' }}>Diarsipkan</option>
                                            </select>
                                            @error('status')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <!-- Publish Date -->
                                        <div class="mb-3" id="publishDateField"
                                             style="{{ old('status', $article->status) === 'published' ? 'display: block;' : 'display: none;' }}">
                                            <label for="published_at" class="form-label">Tanggal Publish</label>
                                            <input type="datetime-local" class="form-control @error('published_at') is-invalid @enderror"
                                                   id="published_at" name="published_at"
                                                   value="{{ old('published_at', $article->published_at ? $article->published_at->format('Y-m-d\TH:i') : '') }}">
                                            @error('published_at')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>

                                <!-- Featured Image -->
                                <div class="card mb-4">
                                    <div class="card-header">
                                        <h6 class="mb-0">Gambar Unggulan</h6>
                                    </div>
                                    <div class="card-body">
                                        <!-- Current Image -->
                                        @if($article->featured_image)
                                        <div class="mb-3" id="currentImage">
                                            <label class="form-label">Gambar Saat Ini:</label>
                                            <div class="position-relative">
                                                <img src="{{ $article->featured_image_url }}" alt="{{ $article->title }}"
                                                     class="img-fluid rounded" style="max-height: 200px;">
                                                <button type="button" class="btn btn-sm btn-outline-danger position-absolute top-0 end-0 m-2"
                                                        onclick="$('#currentImage').hide(); $('#featured_image').prop('required', true);">
                                                    <i class="bx bx-trash"></i>
                                                </button>
                                            </div>
                                        </div>
                                        @endif

                                        <div class="mb-3">
                                            <input type="file" class="form-control @error('featured_image') is-invalid @enderror"
                                                   id="featured_image" name="featured_image" accept="image/*">
                                            <small class="text-muted">Format: JPG, PNG, GIF. Maksimal 2MB</small>
                                            @error('featured_image')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <!-- New Image Preview -->
                                        <div id="imagePreview" style="display: none;">
                                            <label class="form-label">Preview Gambar Baru:</label>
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
                                        <h6 class="mb-0">SEO Settings</h6>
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
                                                   id="meta_title" name="meta_title" value="{{ old('meta_title', $article->meta_title) }}"
                                                   maxlength="60">
                                            <div class="form-text">
                                                <span id="metaTitleCount">0</span>/60 karakter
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
                                                      maxlength="160">{{ old('meta_description', $article->meta_description) }}</textarea>
                                            <div class="form-text">
                                                <span id="metaDescCount">0</span>/160 karakter
                                            </div>
                                            @error('meta_description')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <!-- Keywords -->
                                        <div class="mb-3">
                                            <label for="meta_keywords" class="form-label">Keywords</label>
                                            <input type="text" class="form-control @error('meta_keywords') is-invalid @enderror"
                                                   id="meta_keywords" name="meta_keywords" value="{{ old('meta_keywords', $article->meta_keywords) }}"
                                                   placeholder="keyword1, keyword2, keyword3">
                                            <small class="text-muted">Pisahkan dengan koma</small>
                                            @error('meta_keywords')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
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
                                <button type="submit" name="action" value="draft" class="btn btn-outline-primary me-2">
                                    <i class="bx bx-save me-2"></i>Simpan sebagai Draft
                                </button>
                                <button type="submit" name="action" value="publish" class="btn btn-primary">
                                    <i class="bx bx-check me-2"></i>{{ $article->status === 'published' ? 'Update & Publikasikan' : 'Publikasikan' }}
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
        placeholder: 'Tulis konten artikel di sini...',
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

    // Auto generate slug from title (only if manually changed)
    let slugManuallyChanged = false;
    $('#slug').on('input', function() {
        slugManuallyChanged = true;
    });

    $('#title').on('input', function() {
        if (!slugManuallyChanged) {
            const title = $(this).val();
            const slug = generateSlug(title);
            $('#slug').val(slug);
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

    // Show/hide publish date field based on status
    $('#status').change(function() {
        if ($(this).val() === 'published') {
            $('#publishDateField').show();
        } else {
            $('#publishDateField').hide();
        }
    });

    // Image preview
    $('#featured_image').change(function() {
        const file = this.files[0];
        if (file) {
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

    // Character counters
    $('#meta_title').on('input', updateMetaTitleCount);
    $('#meta_description').on('input', updateMetaDescCount);

    function updateMetaTitleCount() {
        const count = $('#meta_title').val().length;
        $('#metaTitleCount').text(count);
        if (count > 60) {
            $('#metaTitleCount').addClass('text-danger');
        } else {
            $('#metaTitleCount').removeClass('text-danger');
        }
    }

    function updateMetaDescCount() {
        const count = $('#meta_description').val().length;
        $('#metaDescCount').text(count);
        if (count > 160) {
            $('#metaDescCount').addClass('text-danger');
        } else {
            $('#metaDescCount').removeClass('text-danger');
        }
    }

    // Auto generate SEO
    $('#generateSEO').click(function() {
        const title = $('#title').val();
        const content = $('#summernote').summernote('code');

        if (!title) {
            alert('Masukkan judul terlebih dahulu');
            return;
        }

        // Generate meta title
        if ($('#meta_title').val() === '' || confirm('Timpa meta title yang ada?')) {
            $('#meta_title').val(title);
        }

        // Generate meta description from content
        if ($('#meta_description').val() === '' || confirm('Timpa meta description yang ada?')) {
            if (content) {
                const textContent = $('<div>').html(content).text();
                const metaDesc = textContent.substring(0, 160);
                $('#meta_description').val(metaDesc);
            }
        }

        // Generate keywords
        if ($('#meta_keywords').val() === '' || confirm('Timpa keywords yang ada?')) {
            const keywords = extractKeywords(title + ' ' + content);
            $('#meta_keywords').val(keywords);
        }

        updateMetaTitleCount();
        updateMetaDescCount();
    });

    // Extract keywords function
    function extractKeywords(text) {
        const stopWords = ['dan', 'atau', 'yang', 'untuk', 'dari', 'dengan', 'dalam', 'pada', 'adalah', 'akan'];
        const words = text.toLowerCase()
            .replace(/[^\w\s]/g, '')
            .split(/\s+/)
            .filter(word => word.length > 3 && !stopWords.includes(word));

        const wordCount = {};
        words.forEach(word => {
            wordCount[word] = (wordCount[word] || 0) + 1;
        });

        return Object.keys(wordCount)
            .sort((a, b) => wordCount[b] - wordCount[a])
            .slice(0, 8)
            .join(', ');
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

    // Form submission handler
    $('#articleForm').submit(function(e) {
        const action = $('button[type="submit"]:focus').val() ||
                        $('button[type="submit"][name="action"]:last').val();

        if (action === 'publish') {
            $('#status').val('published');
        } else {
            $('#status').val('draft');
        }
    });

    // Initialize counters
    updateMetaTitleCount();
    updateMetaDescCount();
});
</script>
@endsection
