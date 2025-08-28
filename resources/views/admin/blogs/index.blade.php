{{-- resources/views/admin/blogs/index.blade.php --}}
@extends('admin.layout')

@push('styles')
    <style>
        :root {
            --yukon-light:  #7A9EAB;
            --yukon-dark:   #54654f;
            --yukon-muted:  #2F2F2F;
            --yukon-accent: #8db3be;
        }
        .card {
            border: none;
            border-radius: .75rem;
            box-shadow: 0 6px 18px rgba(0,0,0,0.08);
        }
        .card-header {
            background: linear-gradient(135deg, var(--yukon-light), var(--yukon-dark));
            color: #fff;
            font-weight: 600;
        }
        .btn-yukon {
            background: white;
            border: thin solid var(--yukon-dark);
            color: var(--yukon-dark);
            transition: background .2s, color .2s;
        }
        .btn-yukon:hover {
            background: var(--yukon-dark);
            color: white;
        }
        .badge-pub { background-color: var(--yukon-light); color: #fff; }
        .badge-unpub { background-color: var(--yukon-muted); color: #fff; }
        .badge-cat {
            display: inline-block;
            color: #fff;
            font-weight: 500;
            font-size: .85em;
        }
        /* tiny visibility flag */
        .vis-flag{display:inline-block;width:1.25em;text-align:center;font-weight:700;}
        .vis-true{color:#16a34a;}   /* green */
        .vis-false{color:#b91c1c;}  /* red  */
    </style>
@endpush

@section('content')
    @php
        $qs          = request()->all();
        $currentSort = request('sort_by','id');
        $currentDir  = request('sort_dir','desc');
        function sortLink($label,$col,$qs,$cs,$cd){
            $dir = ($cs===$col && $cd==='asc')?'desc':'asc';
            $qs['sort_by']=$col;
            $qs['sort_dir']=$dir;
            $arrow = $cs===$col ? ($cd==='asc'?' ↑':' ↓') : '';
            return '<a href="'.route('admin.blogs.index',$qs).'" class="text-decoration-none text-dark">'.$label.$arrow.'</a>';
        }
        $categoryColors=[1=>'#E07A5F',2=>'#3D5A80',3=>'#98C1D9',4=>'#54654f'];
    @endphp

    {{-- SEARCH + FILTER --}}
    <form method="GET" action="{{route('admin.blogs.index')}}" class="mb-4 d-flex flex-wrap gap-2 align-items-center">
        <div class="input-group w-auto">
            <input type="search" name="q" class="form-control" placeholder="Search title…" value="{{request('q')}}">
            <select name="status" class="form-select">
                <option value="all" {{request('status','all')==='all'?'selected':''}}>All</option>
                <option value="published" {{request('status')==='published'?'selected':''}}>Published</option>
                <option value="draft" {{request('status')==='draft'?'selected':''}}>Draft</option>
            </select>
            <select name="category" class="form-select">
                <option value="all" {{request('category','all')==='all'?'selected':''}}>All Categories</option>
                @foreach($categories as $cat)
                    <option value="{{$cat->id}}" {{(string)request('category')===(string)$cat->id?'selected':''}}>
                        {{$cat->name}}
                    </option>
                @endforeach
            </select>
            <button class="btn btn-outline-secondary" type="submit">Search</button>
        </div>
        <a href="{{route('admin.blogs.create')}}" class="btn btn-yukon ms-auto">+ New Post</a>
    </form>

    {{-- BLOG LIST --}}
    <div class="card shadow-sm">
        <div class="card-header">Blog List</div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="bg-light">
                    <tr>
                        <th style="width:5%;">{!! sortLink('ID','id',$qs,$currentSort,$currentDir) !!}</th>
                        <th>{!! sortLink('Title','title',$qs,$currentSort,$currentDir) !!}</th>
                        <th>Category</th>
                        <th>Status</th>
                        <th class="text-center" style="width:6%;">Visible</th>
                        <th style="width:15%;">{!! sortLink('Published','published_at',$qs,$currentSort,$currentDir) !!}</th>
                        <th class="text-end" style="width:15%;">Actions</th>
                    </tr>
                    </thead>
                    <tbody>
                    @forelse($blogs as $blog)
                        <tr>
                            <td><code>{{$blog->id}}</code></td>
                            <td class="text-dark">{{Str::limit($blog->title,100)}}</td>
                            <td>
                                @if($blog->category)
                                    @php $c = $categoryColors[$blog->category->id] ?? 'var(--yukon-accent)'; @endphp
                                    <span class="badge badge-cat" style="background-color: {{$c}};">
                                        {{$blog->category->name}}
                                    </span>
                                @else — @endif
                            </td>
                            <td>
                                @if($blog->published_at)
                                    <span class="badge badge-pub">Published</span>
                                @else
                                    <span class="badge badge-unpub">Draft</span>
                                @endif
                            </td>

                            {{-- NEW tiny visible column --}}
                            <td class="text-center">
                                {!! $blog->visible
                                    ? '<span class="vis-flag vis-true" title="Visible" aria-label="Visible">✓</span>'
                                    : '<span class="vis-flag vis-false" title="Hidden" aria-label="Hidden">✗</span>' !!}
                            </td>

                            <td>{{optional($blog->published_at)->toDateString() ?? '—'}}</td>
                            <td class="text-end">
                                <a href="{{route('admin.blogs.edit',$blog)}}" class="btn btn-sm btn-outline-secondary me-1">
                                    Edit
                                </a>
                                <button type="button"
                                        class="btn btn-sm btn-outline-danger delete-btn"
                                        data-url="{{route('admin.blogs.destroy',$blog)}}">
                                    Delete
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-4 text-muted">No posts found.</td>
                        </tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        @if($blogs->hasPages())
            <div class="card-footer bg-white d-flex justify-content-center">
                {{$blogs->links()}}
            </div>
        @endif
    </div>

    {{-- DELETE CONFIRMATION MODAL --}}
    <div class="modal fade" id="deleteModal" tabindex="-1" aria-labelledby="deleteModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="deleteModalLabel">Confirm Delete</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    Are you sure you want to delete this post? This action cannot be undone.
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <form id="deleteForm" method="POST" action="">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">Yes, Delete</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function(){
            var deleteModalEl = document.getElementById('deleteModal');
            var deleteModal   = new bootstrap.Modal(deleteModalEl);
            var deleteForm    = document.getElementById('deleteForm');

            document.querySelectorAll('.delete-btn').forEach(function(btn){
                btn.addEventListener('click', function(){
                    deleteForm.action = this.dataset.url;
                    deleteModal.show();
                });
            });
        });
    </script>
@endpush
