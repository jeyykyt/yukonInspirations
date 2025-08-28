{{-- resources/views/admin/blogs/_form.blade.php --}}

@push('styles')
    <style>
        :root { --yukon-light:#7A9EAB; --yukon-dark:#4b5a45; --yukon-accent:#8db3be; }
        .bg-form{background:#fff;border-radius:.75rem;box-shadow:0 4px 12px rgba(0,0,0,.05);padding:2rem;}
        .form-label{color:var(--yukon-dark);font-weight:500;}
        .form-control:focus,.form-select:focus,.form-check-input:focus{border-color:var(--yukon-light);box-shadow:0 0 0 .2rem rgba(122,158,171,.25);}
        .btn-yukon{background:#fff;border:solid thin var(--yukon-dark);color:var(--yukon-dark);transition:.2s;}
        .btn-yukon:hover{background:var(--yukon-dark);color:#fff;}
        .img-preview{max-height:150px;border-radius:.375rem;display:block;margin-top:.5rem;}
        .subtle{font-size:.85rem;color:#6b7280;}
        .chip-list{display:flex;flex-direction:column;gap:.5rem;margin-top:.5rem;}
        .repeater-row{display:grid;grid-template-columns:1fr auto;gap:.75rem;margin-bottom:.25rem;}
        /* Gallery rows (image, alt, caption, remove) */
        .gallery-row{display:grid;grid-template-columns:auto 1fr 1fr auto;gap:.75rem;align-items:center;margin-bottom:.5rem;padding:.25rem .25rem;}
        .gallery-row img{max-height:80px;border-radius:.375rem;cursor:grab;}
        .drag-handle{cursor:grab; user-select:none; font-size:1.25rem; line-height:1; color:var(--yukon-dark); padding:0 .35rem;}
        .gallery-row.is-dragging{background:#f9fafb;border-radius:.5rem;}
        .counter{font-size:.8rem;color:#6b7280;float:right;margin-top:.25rem;}
        .divider{border-top:1px solid #e5e7eb;margin:1.5rem 0;}
        .focal-wrap{
            position:relative; max-width:600px; aspect-ratio:16/9;
            background:#f3f4f6; border:1px dashed #d1d5db; border-radius:.5rem; overflow:hidden;
        }
        .focal-wrap img{ width:100%; height:100%; object-fit:cover; display:block; }
        .focal-dot{
            position:absolute; width:14px; height:14px; border-radius:50%;
            outline:2px solid #111827; background:#fff; transform:translate(-50%,-50%);
            cursor:grab; box-shadow:0 1px 4px rgba(0,0,0,.25);
        }
    </style>
@endpush

@php $isEdit = isset($blog) && $blog->exists; @endphp

<div class="bg-form mb-4">
    <form method="POST"
          action="{{ $isEdit ? route('admin.blogs.update',$blog) : route('admin.blogs.store') }}"
          enctype="multipart/form-data">
        @csrf
        @if($isEdit) @method('PUT') @endif

        <div class="row g-4">

            {{-- Title --}}
            <div class="col-md-6">
                <label for="title" class="form-label">Title <span class="text-danger">*</span></label>
                <input type="text" id="title" name="title"
                       value="{{ old('title', $blog->title ?? '') }}"
                       class="form-control" required>
            </div>

            {{-- Slug (readonly on edit) --}}
            @if($isEdit)
                <div class="col-md-6">
                    <label for="slug" class="form-label">Slug</label>
                    <input type="text" id="slug" name="slug"
                           value="{{ old('slug', $blog->slug) }}"
                           class="form-control" readonly>
                </div>
            @endif

            {{-- Featured Name --}}
            <div class="col-md-6">
                <label for="name" class="form-label">Featured Name</label>
                <input type="text" id="name" name="name"
                       value="{{ old('name', $blog->name ?? '') }}"
                       class="form-control">
            </div>

            {{-- Location --}}
            <div class="col-md-6">
                <label for="location" class="form-label">Location</label>
                <input type="text" id="location" name="location"
                       value="{{ old('location', $blog->location ?? '') }}"
                       class="form-control">
            </div>

            {{-- Category (required) --}}
            <div class="col-md-6">
                <label for="category" class="form-label">Category <span class="text-danger">*</span></label>
                <select id="category" name="category_id" class="form-select" required>
                    <option value="">— select —</option>
                    @foreach(\App\Models\Category::pluck('name','id') as $id => $label)
                        <option value="{{ $id }}" @selected(old('category_id', $blog->category_id ?? '') == $id)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>

            {{-- Hero Image + alt --}}
            <div class="col-md-6">
                <label for="image" class="form-label">Hero Image @if(!$isEdit)<span class="text-danger">*</span>@endif</label>
                <input type="file" id="image" name="image_path" class="form-control" {{ $isEdit ? '' : 'required' }}>
                @if($isEdit && $blog->image_path)
                    <img src="{{ asset($blog->image_path) }}" alt="Current hero" class="img-preview">
                @endif
                <input type="text" name="hero_alt" class="form-control mt-2"
                       placeholder="Hero image alt text"
                       value="{{ old('hero_alt', $blog->hero_alt ?? '') }}">
                <div class="subtle">Describe subject + scene + context (e.g., “Mother holding baby in tall grass at sunrise in Whitehorse”).</div>
            </div>

            {{-- Hero (mobile override) --}}
            <div class="col-md-6">
                <label for="hero_mobile_image_path" class="form-label">Hero Image (Mobile override)</label>
                <input type="file" id="hero_mobile_image_path" name="hero_mobile_image_path" class="form-control" accept="image/*">
                @if($isEdit && $blog->hero_mobile_image_path)
                    <img src="{{ asset($blog->hero_mobile_image_path) }}" alt="Mobile hero" class="img-preview">
                @endif
                <div class="subtle">Optional: supply a portrait/vertical crop used for phones.</div>
            </div>

            {{-- Overlay / Heights --}}
            <div class="col-md-6">
                <label class="form-label">Hero Overlay (darken)</label>
                <input type="range" name="hero_overlay" min="0" max="1" step="0.05"
                       value="{{ old('hero_overlay', $blog->hero_overlay ?? 0.35) }}"
                       class="form-range">
                <div class="row g-2 mt-2">
                    <div class="col">
                        <label class="form-label">Height (Desktop)</label>
                        <input type="text" name="hero_h_desktop" class="form-control"
                               placeholder="e.g. 70vh"
                               value="{{ old('hero_h_desktop', $blog->hero_h_desktop ?? '70vh') }}">
                    </div>
                    <div class="col">
                        <label class="form-label">Height (Mobile)</label>
                        <input type="text" name="hero_h_mobile" class="form-control"
                               placeholder="e.g. 60vh"
                               value="{{ old('hero_h_mobile', $blog->hero_h_mobile ?? '60vh') }}">
                    </div>
                </div>
            </div>

            {{-- Text alignment / color --}}
            <div class="col-md-6">
                <label class="form-label d-block">Hero Text Alignment</label>
                <div class="d-flex gap-2">
                    <select name="hero_h_align" class="form-select" style="max-width: 160px;">
                        @foreach(['left','center','right'] as $opt)
                            <option value="{{ $opt }}" @selected(old('hero_h_align', $blog->hero_h_align ?? 'center') === $opt)>{{ ucfirst($opt) }}</option>
                        @endforeach
                    </select>
                    <select name="hero_v_align" class="form-select" style="max-width: 160px;">
                        @foreach(['top','middle','bottom'] as $opt)
                            <option value="{{ $opt }}" @selected(old('hero_v_align', $blog->hero_v_align ?? 'middle') === $opt)>{{ ucfirst($opt) }}</option>
                        @endforeach
                    </select>
                    <input type="text" name="hero_text_color" class="form-control" style="max-width: 140px;"
                           placeholder="#ffffff"
                           value="{{ old('hero_text_color', $blog->hero_text_color ?? '#ffffff') }}">
                </div>
                <div class="subtle mt-1">Pick horizontal + vertical placement and optional text color.</div>
            </div>

            {{-- Focal point picker (drag the dot) --}}
            <div class="col-12">
                <label class="form-label">Hero Focal Point (drag the dot)</label>
                <div id="focal-wrap" class="focal-wrap">
                    <img id="focal-img"
                         src="{{ asset(old('image_path_preview') ?: ($blog->image_path ?? '')) }}"
                         alt=""
                         onerror="this.style.display='none'">
                    <div id="focal-dot" class="focal-dot"></div>
                </div>
                <input type="hidden" id="hero_pos_x" name="hero_pos_x" value="{{ old('hero_pos_x', $blog->hero_pos_x ?? 50) }}">
                <input type="hidden" id="hero_pos_y" name="hero_pos_y" value="{{ old('hero_pos_y', $blog->hero_pos_y ?? 50) }}">
                <div class="subtle">This controls <code>background-position</code> so the subject stays in frame on all screens.</div>
            </div>

            {{-- First Image (no alt) --}}
            <div class="col-md-6">
                <label for="first_image_path" class="form-label">First Image</label>
                <input type="file" id="first_image_path" name="first_image_path" class="form-control">
                @if($isEdit && $blog->first_image_path)
                    <img src="{{ asset($blog->first_image_path) }}" alt="" class="img-preview">
                @endif
            </div>

            {{-- Second Image (no alt) --}}
            <div class="col-md-6">
                <label for="second_image_path" class="form-label">Second Image</label>
                <input type="file" id="second_image_path" name="second_image_path" class="form-control">
                @if($isEdit && $blog->second_image_path)
                    <img src="{{ asset($blog->second_image_path) }}" alt="" class="img-preview">
                @endif
            </div>

            {{-- Description --}}
            <div class="col-12">
                <label for="description" class="form-label">Subtitle
{{--                    <span class="text-danger">*</span>--}}
                </label>
                <textarea id="description" name="description" class="form-control" rows="5" >{{ old('description', $blog->description ?? '') }}</textarea>
            </div>

            {{-- Excerpt --}}
            <div class="col-md-12">
                <label for="excerpt" class="form-label">Excerpt</label>
                <textarea id="excerpt" name="excerpt" class="form-control" rows="2">{{ old('excerpt', $blog->excerpt ?? '') }}</textarea>
            </div>

            {{-- Meta Title --}}
            <div class="col-md-12">
                <label for="meta_title" class="form-label">Meta Title <span class="subtle">(≤ 60 chars)</span></label>
                <input type="text" id="meta_title" name="meta_title" maxlength="60"
                       value="{{ old('meta_title', $blog->meta_title ?? '') }}"
                       class="form-control">
                <div class="counter"><span id="mt-count">0</span>/60</div>
            </div>

            {{-- Meta Description --}}
            <div class="col-md-12">
                <label for="meta_description" class="form-label">Meta Description <span class="subtle">(155–160 chars)</span></label>
                <input type="text" id="meta_description" name="meta_description" maxlength="160"
                       value="{{ old('meta_description', $blog->meta_description ?? '') }}"
                       class="form-control">
                <div class="counter"><span id="md-count">0</span>/160</div>
            </div>

            {{-- Published / Priority --}}
            <div class="col-md-6">
                <label for="published_at" class="form-label">Published At</label>
                <input type="date" id="published_at" name="published_at"
                       value="{{ old('published_at', optional($blog->published_at ?? null)->toDateString()) }}"
                       class="form-control">
            </div>
            <div class="col-md-6">
                <label for="priority" class="form-label">Priority</label>
                <input type="number" id="priority" name="priority" min="0"
                       value="{{ old('priority', $blog->priority ?? 0) }}"
                       class="form-control">
            </div>

            {{-- Highlighted / Visible --}}
            <div class="col-md-6 d-flex align-items-center">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" id="highlighted" name="highlighted" value="1"
                        @checked(old('highlighted', $blog->highlighted ?? false))>
                    <label class="form-check-label" for="highlighted">Highlight on Homepage</label>
                </div>
            </div>
            <div class="col-md-6 d-flex align-items-center">
                <div class="form-check">
                    <input type="hidden" name="visible" value="0">
                    <input class="form-check-input" type="checkbox" id="visible" name="visible" value="1"
                        @checked(old('visible', $blog->visible ?? false))>
                    <label class="form-check-label" for="visible">Visible</label>
                </div>
            </div>

            <div class="divider"></div>

            {{-- SEO Keyword Buckets --}}
            <div class="col-12">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <h5 class="m-0">SEO Keywords & Phrases</h5>
                    <button type="button" class="btn btn-sm btn-yukon" id="btn-fill-client">Quick-fill from client brief</button>
                </div>

                <div class="d-flex justify-content-between align-items-center">
                    <label class="form-label m-0">Primary Keywords</label>
                    <button type="button" class="btn btn-sm btn-yukon" id="btn-add-primary">+ Add</button>
                </div>
                <div id="repeater-primary" class="chip-list"></div>

                <div class="d-flex justify-content-between align-items-center mt-3">
                    <label class="form-label m-0">Secondary Keywords</label>
                    <button type="button" class="btn btn-sm btn-yukon" id="btn-add-secondary">+ Add</button>
                </div>
                <div id="repeater-secondary" class="chip-list"></div>

                <div class="d-flex justify-content-between align-items-center mt-3">
                    <label class="form-label m-0">Long-tail Phrases</label>
                    <button type="button" class="btn btn-sm btn-yukon" id="btn-add-longtail">+ Add</button>
                </div>
                <div id="repeater-longtail" class="chip-list"></div>

                <div class="d-flex justify-content-between align-items-center mt-3">
                    <label class="form-label m-0">Local Keywords</label>
                    <button type="button" class="btn btn-sm btn-yukon" id="btn-add-local">+ Add</button>
                </div>
                <div id="repeater-local" class="chip-list"></div>
            </div>

            <div class="divider"></div>

            {{-- Gallery (drag to reorder) --}}
            <div class="col-12">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <h5 class="m-0">Gallery Images (drag rows to reorder)</h5>
                    <button type="button" class="btn btn-sm btn-yukon" id="btn-add-image">+ Add image</button>
                </div>

                <div id="gallery-list">
                    {{-- Existing images become draggable rows --}}
                    @if($isEdit && $blog->images->count())
                        @foreach($blog->images as $img)
                            <div class="gallery-row">
                                {{-- handle + image (either can drag) --}}
                                <span class="drag-handle" title="Drag to reorder">⋮⋮</span>
                                <img src="{{ asset($img->image_path) }}" alt="" />
                                <input type="text" class="form-control" value="{{ $img->alt }}" placeholder="Alt (existing)" disabled>
                                <div class="d-flex align-items-center gap-2">
                                    <div class="form-check me-2">
                                        <input class="form-check-input" type="checkbox" name="remove_image_ids[]" value="{{ $img->id }}" id="rm{{ $img->id }}">
                                        <label for="rm{{ $img->id }}" class="form-check-label">Remove</label>
                                    </div>
                                </div>
                                {{-- hidden sort holder updated by JS --}}
                                <input type="hidden" class="existing-sort-order" name="existing_sort_orders[{{ $img->id }}]" value="{{ $img->sort_order }}">
                            </div>
                        @endforeach
                    @endif
                </div>
            </div>

            {{-- Submit --}}
            <div class="col-12 text-end">
                <button type="submit" class="btn btn-yukon px-4">{{ $isEdit ? 'Update Post' : 'Publish Post' }}</button>
            </div>
        </div>
    </form>
</div>

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.2/Sortable.min.js"></script>
    <script>
        (function(){
            // ---------- counters ----------
            const mt=document.getElementById('meta_title'), md=document.getElementById('meta_description');
            const mtc=document.getElementById('mt-count'), mdc=document.getElementById('md-count');
            function setCount(inp,out){ if(!inp||!out) return; out.textContent=(inp.value||'').length; }
            mt && (mt.addEventListener('input',()=>setCount(mt,mtc)), setCount(mt,mtc));
            md && (md.addEventListener('input',()=>setCount(md,mdc)), setCount(md,mdc));

            // ---------- generic repeater factory (SEO lists) ----------
            function repeater(rootId, name, initial=[]) {
                const root=document.getElementById(rootId);
                const add=(val='')=>{
                    const wrap=document.createElement('div');
                    wrap.className='repeater-row';
                    wrap.innerHTML=`
                    <input type="text" name="${name}[]" class="form-control" placeholder="Add item…" value="${(val||'').replaceAll('"','&quot;')}">
                    <button type="button" class="btn btn-sm btn-yukon">Remove</button>`;
                    wrap.querySelector('button').addEventListener('click',()=>wrap.remove());
                    root.appendChild(wrap);
                };
                (initial||[]).forEach(v=>add(v));
                if(!root.children.length) add('');
                return { add };
            }

            // ---------- load old/model arrays ----------
            const oldPrimary   = @json(old('seo_primary_keywords',   $blog->seo_primary_keywords   ?? []));
            const oldSecondary = @json(old('seo_secondary_keywords', $blog->seo_secondary_keywords ?? []));
            const oldLongtail  = @json(old('seo_longtail_phrases',   $blog->seo_longtail_phrases   ?? []));
            const oldLocal     = @json(old('seo_local_keywords',     $blog->seo_local_keywords     ?? []));

            const Rpri=repeater('repeater-primary','seo_primary_keywords',oldPrimary);
            const Rsec=repeater('repeater-secondary','seo_secondary_keywords',oldSecondary);
            const Rlon=repeater('repeater-longtail','seo_longtail_phrases',oldLongtail);
            const Rloc=repeater('repeater-local','seo_local_keywords',oldLocal);

            // Add buttons for SEO lists
            [['btn-add-primary',Rpri],['btn-add-secondary',Rsec],['btn-add-longtail',Rlon],['btn-add-local',Rloc]]
                .forEach(([id,rep])=>{ const b=document.getElementById(id); if(b) b.addEventListener('click',()=>rep.add('')); });

            // ---------- Quick-fill from client brief (optional) ----------
            const BTN=document.getElementById('btn-fill-client');
            if(BTN) BTN.addEventListener('click', ()=>{
                const primary=[
                    "postpartum body photography","embracing your postpartum body","postpartum self-love",
                    "postpartum body positivity","postpartum photography session","celebrating motherhood photography",
                    "motherhood portrait session Whitehorse","postpartum portrait photography Yukon","body positivity photography"
                ];
                const secondary=[
                    "Whitehorse maternity and postpartum photographer","Yukon portrait photographer",
                    "motherhood photography in nature","postpartum body celebration",
                    "natural light portrait photographer Whitehorse","outdoor motherhood photography Yukon",
                    "authentic postpartum photography","empowering women through photography",
                    "storytelling portraits Whitehorse","motherhood journey photography"
                ];
                const longtail=[
                    "How to embrace your postpartum body through photography",
                    "Postpartum portraits that celebrate love and change",
                    "Why your postpartum body deserves to be photographed",
                    "Motherhood photography in Whitehorse, Yukon",
                    "Outdoor postpartum portraits surrounded by Yukon beauty",
                    "Capturing the beauty of postpartum with natural light photography"
                ];
                const local=[
                    "Whitehorse postpartum photographer","Yukon motherhood portraits",
                    "postpartum body photography Whitehorse","outdoor photography sessions Whitehorse Yukon",
                    "Yukon family and motherhood photographer"
                ];

                ['repeater-primary','repeater-secondary','repeater-longtail','repeater-local'].forEach(id=>{
                    const el=document.getElementById(id); while(el.firstChild) el.removeChild(el.firstChild);
                });
                primary.forEach(v=>Rpri.add(v));
                secondary.forEach(v=>Rsec.add(v));
                longtail.forEach(v=>Rlon.add(v));
                local.forEach(v=>Rloc.add(v));

                const t=document.getElementById('meta_title');
                const d=document.getElementById('meta_description');
                if(t && !t.value) t.value="Embracing Your Postpartum Body | Whitehorse Photographer";
                if(d && !d.value) d.value="Celebrate your postpartum body with authentic motherhood photography in Whitehorse, Yukon. Outdoor portraits that honour love, change, and self-acceptance.";
                setCount(mt,mtc); setCount(md,mdc);

                const altHero=document.querySelector('input[name="hero_alt"]');
                const altSamples=[
                    "Mother holding her baby in tall grass during postpartum photography session in Whitehorse, Yukon",
                    "Authentic postpartum portrait of mother and child celebrating body positivity in nature",
                    "Outdoor motherhood photography in Whitehorse with natural light and mountain views",
                    "Postpartum body photography capturing love, change, and strength",
                    "Mother embracing postpartum journey during Yukon portrait session",
                    "Whitehorse photographer capturing motherhood portraits in golden morning light"
                ];
                if(altHero && !altHero.value) altHero.value=altSamples[0];
            });

            // ============= GALLERY: single, non-duplicated implementation =============
            const gallery  = document.getElementById('gallery-list');
            const btnAdd   = document.getElementById('btn-add-image');
            let galleryIdx = 0; // for new rows

            function reindexGallery(){
                const rows = gallery.querySelectorAll('.gallery-row');
                rows.forEach((row, idx) => {
                    const ex = row.querySelector('input.existing-sort-order'); // existing images
                    if (ex) ex.value = idx;
                    const nw = row.querySelector('input.sort-order');          // new rows
                    if (nw) nw.value = idx;
                });
            }

            // one Sortable only
            new Sortable(gallery, {
                handle: '.drag-handle, img',
                animation: 150,
                onEnd: reindexGallery
            });

            function addImageRow(){
                const idx = galleryIdx++;
                const row = document.createElement('div');
                row.className = 'gallery-row';
                row.innerHTML = `
                <span class="drag-handle" title="Drag to reorder">⋮⋮</span>
                <input type="file" name="images[${idx}][file]" class="form-control" accept="image/*">
                <input type="text" name="images[${idx}][alt]" class="form-control" placeholder="Alt text (describe subject & scene)">
                <div class="d-flex gap-2 align-items-center">
                    <button type="button" class="btn btn-sm btn-yukon btn-remove-row">Remove</button>
                </div>
                <input type="hidden" name="images[${idx}][sort_order]" class="sort-order" value="0">
            `;
                row.querySelector('.btn-remove-row').addEventListener('click', ()=>{ row.remove(); reindexGallery(); });
                gallery.appendChild(row);
                reindexGallery();
            }

            btnAdd && btnAdd.addEventListener('click', addImageRow);

            // before submit: remove blank new rows; renumber; set sort
            const form = document.querySelector('form');
            form && form.addEventListener('submit', () => {
                // remove new rows without a chosen file
                gallery.querySelectorAll('.gallery-row').forEach(row => {
                    const file = row.querySelector('input[type="file"][name^="images["]');
                    if (file && file.files.length === 0) row.remove();
                });

                // re-number remaining new rows to images[0..n]
                let newIdx = 0;
                gallery.querySelectorAll('.gallery-row').forEach(row => {
                    const file = row.querySelector('input[type="file"][name^="images["]');
                    if (file) {
                        const alt  = row.querySelector('input[name^="images["][name$="[alt]"]');
                        const sort = row.querySelector('input[name^="images["][name$="[sort_order]"]');
                        file.name = `images[${newIdx}][file]`;
                        if (alt)  alt.name  = `images[${newIdx}][alt]`;
                        if (sort) sort.name = `images[${newIdx}][sort_order]`;
                        newIdx++;
                    }
                });

                reindexGallery();
            });
            // ========================================================================
        })();


    </script>

    <script src="https://cdn.jsdelivr.net/npm/tinymce@6/tinymce.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            tinymce.init({
                selector: '#excerpt',
                menubar: false,
                branding: false,
                plugins: 'autolink link lists advlist paste charmap',
                toolbar: 'undo redo | blocks fontsize | bold italic underline | bullist numlist | link removeformat',
                block_formats: 'Paragraph=p; Heading 2=h2; Heading 3=h3; Heading 4=h4',
                fontsize_formats: '14px 16px 18px 20px 24px 28px 32px',
                height: 480
            });
        });
    </script>


    <script>
        (function(){
            const wrap = document.getElementById('focal-wrap');
            const dot  = document.getElementById('focal-dot');
            const xInp = document.getElementById('hero_pos_x');
            const yInp = document.getElementById('hero_pos_y');

            function placeDot(px, py){
                dot.style.left = px + '%';
                dot.style.top  = py + '%';
            }
            // init
            placeDot(parseFloat(xInp.value||50), parseFloat(yInp.value||50));

            function setFromEvent(e){
                const r = wrap.getBoundingClientRect();
                let x = ((e.clientX - r.left) / r.width)  * 100;
                let y = ((e.clientY - r.top)  / r.height) * 100;
                x = Math.min(100, Math.max(0, x));
                y = Math.min(100, Math.max(0, y));
                xInp.value = x.toFixed(2);
                yInp.value = y.toFixed(2);
                placeDot(x, y);
            }

            let dragging = false;
            ['mousedown','touchstart'].forEach(ev=>{
                wrap.addEventListener(ev, (e)=>{ dragging = true; setFromEvent(e.touches?.[0]||e); });
            });
            ['mousemove','touchmove'].forEach(ev=>{
                document.addEventListener(ev, (e)=>{ if(!dragging) return; setFromEvent(e.touches?.[0]||e); }, {passive:false});
            });
            ['mouseup','mouseleave','touchend','touchcancel'].forEach(ev=>{
                document.addEventListener(ev, ()=> dragging = false);
            });

            // Preview change when main hero file changes
            const heroFile = document.getElementById('image');
            if (heroFile) {
                heroFile.addEventListener('change', () => {
                    const f = heroFile.files?.[0]; if(!f) return;
                    const img = document.getElementById('focal-img');
                    img.style.display='block';
                    img.src = URL.createObjectURL(f);
                });
            }
        })();
    </script>

@endpush
