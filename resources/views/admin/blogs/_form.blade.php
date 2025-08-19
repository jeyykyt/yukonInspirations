{{-- resources/views/admin/blogs/_form.blade.php --}}

@push('styles')
    <style>
        :root {
            --yukon-light:  #7A9EAB;
            --yukon-dark:   #4b5a45;
            --yukon-accent: #8db3be;
        }
        .bg-form {
            background: #fff;
            border-radius: .75rem;
            box-shadow: 0 4px 12px rgba(0,0,0,0.05);
            padding: 2rem;
        }
        .form-label {
            color: var(--yukon-dark);
            font-weight: 500;
        }
        .form-control:focus,
        .form-select:focus,
        .form-check-input:focus {
            border-color: var(--yukon-light);
            box-shadow: 0 0 0 .2rem rgba(122,158,171,0.25);
        }
        .btn-yukon {
            background: white;
            border: solid;
            border-width: thin;
            border-color: var(--yukon-dark);
            color: var(--yukon-dark);
            transition: background .2s;
        }
        .btn-yukon:hover {
            background: var(--yukon-dark);
            color: white;
        }

        .img-preview {
            max-height: 150px;
            border-radius: .375rem;
            display: block;
            margin-top: .5rem;
        }
    </style>
@endpush

@php
    $isEdit = isset($blog) && $blog->exists;
@endphp

<div class="bg-form mb-4">
    <form method="POST"
          action="{{ $isEdit
            ? route('admin.blogs.update', $blog)
            : route('admin.blogs.store') }}"
          enctype="multipart/form-data">
        @csrf
        @if($isEdit) @method('PUT') @endif

        <div class="row g-4">

            {{-- Title --}}
            <div class="col-md-6">
                <label for="title" class="form-label">
                    Title <span class="text-danger">*</span>
                </label>
                <input type="text"
                       id="title"
                       name="title"
                       value="{{ old('title', $blog->title ?? '') }}"
                       class="form-control"
                       required>
            </div>

            {{-- Slug (readonly on edit) --}}
            @if($isEdit)
                <div class="col-md-6">
                    <label for="slug" class="form-label">Slug</label>
                    <input type="text"
                           id="slug"
                           name="slug"
                           value="{{ old('slug', $blog->slug) }}"
                           class="form-control"
                           readonly>
                </div>
            @endif

            {{-- Featured Name --}}
            <div class="col-md-6">
                <label for="name" class="form-label">Featured Name</label>
                <input type="text"
                       id="name"
                       name="name"
                       value="{{ old('name', $blog->name ?? '') }}"
                       class="form-control">
            </div>

            {{-- Location --}}
            <div class="col-md-6">
                <label for="location" class="form-label">Location</label>
                <input type="text"
                       id="location"
                       name="location"
                       value="{{ old('location', $blog->location ?? '') }}"
                       class="form-control">
            </div>

            {{-- Category --}}
            <div class="col-md-6">
                <label for="category" class="form-label">Category</label>
                <select id="category"
                        name="category_id"
                        class="form-select">
                    <option value="">— none —</option>
                    @foreach(\App\Models\Category::pluck('name','id') as $id => $label)
                        <option value="{{ $id }}"
                            @selected(old('category_id', $blog->category_id ?? '') == $id)>
                            {{ $label }}
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- Image --}}
            <div class="col-md-6">
                <label for="image" class="form-label">
                    Hero Image @if(!$isEdit)<span class="text-danger">*</span>@endif
                </label>
                <input type="file"
                       id="image"
                       name="image_path"
                       class="form-control"
                    {{ $isEdit ? '' : 'required' }}>
                @if($isEdit && $blog->image_path)
                    <img src="{{ asset($blog->image_path) }}"
                         alt="Current image"
                         class="img-preview">
                @endif
            </div>

            {{-- First Image --}}
            <div class="col-md-6">
                <label for="first_image_path" class="form-label">First Image</label>
                <input type="file"
                       id="first_image_path"
                       name="first_image_path"
                       class="form-control">
                @if($isEdit && $blog->first_image_path)
                    <img src="{{ asset($blog->first_image_path) }}"
                         alt="Current first image"
                         class="img-preview">
                @endif
            </div>

            {{-- Second Image --}}
            <div class="col-md-6">
                <label for="second_image_path" class="form-label">Second Image</label>
                <input type="file"
                       id="second_image_path"
                       name="second_image_path"
                       class="form-control">
                @if($isEdit && $blog->second_image_path)
                    <img src="{{ asset($blog->second_image_path) }}"
                         alt="Current second image"
                         class="img-preview">
                @endif
            </div>


            {{-- Description --}}
            <div class="col-12">
                <label for="description" class="form-label">
                    Subtitle <span class="text-danger">*</span>
                </label>
                <textarea id="description"
                          name="description"
                          class="form-control"
                          rows="5"
                          required>{{ old('description', $blog->description ?? '') }}</textarea>
            </div>

            {{-- Excerpt --}}
            <div class="col-md-6">
                <label for="excerpt" class="form-label">Excerpt</label>
                <textarea id="excerpt"
                          name="excerpt"
                          class="form-control"
                          rows="2">{{ old('excerpt', $blog->excerpt ?? '') }}</textarea>
            </div>

            {{-- Meta Description --}}
            <div class="col-md-6">
                <label for="meta_description" class="form-label">Meta Description</label>
                <input type="text"
                       id="meta_description"
                       name="meta_description"
                       value="{{ old('meta_description', $blog->meta_description ?? '') }}"
                       class="form-control">
            </div>

            {{-- Published At --}}
            <div class="col-md-6">
                <label for="published_at" class="form-label">Published At</label>
                <input type="date"
                       id="published_at"
                       name="published_at"
                       value="{{ old('published_at', optional($blog->published_at)->toDateString()) }}"
                       class="form-control">
            </div>

            {{-- Priority --}}
            <div class="col-md-6">
                <label for="priority" class="form-label">Priority</label>
                <input type="number"
                       id="priority"
                       name="priority"
                       min="0"
                       value="{{ old('priority', $blog->priority ?? 0) }}"
                       class="form-control">
            </div>

            {{-- Highlighted --}}
            <div class="col-md-6 d-flex align-items-center">
                <div class="form-check">
                    <input class="form-check-input"
                           type="checkbox"
                           id="highlighted"
                           name="highlighted"
                           value="1"
                        @checked(old('highlighted', $blog->highlighted ?? false))>
                    <label class="form-check-label" for="highlighted">
                        Highlight on Homepage
                    </label>
                </div>
            </div>

            {{-- Visible --}}

            <div class="col-md-6 d-flex align-items-center">
                <div class="form-check">
                    {{-- 1) Hidden fallback so “visible” is always sent --}}
                    <input type="hidden" name="visible" value="0">

                    {{-- 2) Checkbox itself; default unchecked on create --}}
                    <input class="form-check-input"
                           type="checkbox"
                           id="visible"
                           name="visible"
                           value="1"
                        @checked(old('visible', $blog->visible ?? false))>
                    <label class="form-check-label" for="visible">
                        Visible
                    </label>
                </div>
            </div>

            {{-- Submit --}}
            <div class="col-12 text-end">
                <button type="submit" class="btn btn-yukon px-4">
                    {{ $isEdit ? 'Update Post' : 'Publish Post' }}
                </button>
            </div>

        </div>
    </form>
</div>
