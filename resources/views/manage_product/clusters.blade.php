@extends('template')

@section('page-heading')
    <h4>Cluster</h4>
    <p>Kelola cluster perumahan, apartemen, komersil, dan kavling</p>
@endsection

@section('style')
    <style>
        .cluster-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap: 20px; }
        .cluster-card {
            background: #fff;
            border-radius: 14px;
            border: 1px solid #eee;
            padding: 24px;
            transition: all 0.2s ease;
            text-decoration: none;
            color: inherit;
            display: block;
            position: relative;
            min-height: 160px;
        }
        .cluster-card:hover { box-shadow: 0 6px 20px rgba(0,0,0,0.08); transform: translateY(-2px); color: inherit; text-decoration: none; }
        .cluster-logo { width: 56px; height: 56px; border-radius: 10px; background: #f5f5f5; display: flex; align-items: center; justify-content: center; overflow: hidden; margin-bottom: 14px; }
        .cluster-logo img { width: 100%; height: 100%; object-fit: contain; }
        .cluster-name { font-size: 16px; font-weight: 700; color: #1a1a1a; margin-bottom: 4px; }
        .cluster-meta { font-size: 13px; color: #888; }
        .cluster-badge { position: absolute; top: 16px; right: 16px; }
        .badge-pub { background: #eaf5ec; color: #3a7d44; font-size: 11px; font-weight: 600; padding: 4px 10px; border-radius: 20px; }
        .badge-drf { background: #f5f5f5; color: #888; font-size: 11px; font-weight: 600; padding: 4px 10px; border-radius: 20px; }
        .add-cluster-card {
            background: #f9fdfb;
            border: 2px dashed #c8e6c9;
            border-radius: 14px;
            padding: 24px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            min-height: 160px;
            transition: all 0.2s;
            text-decoration: none;
            color: #3a7d44;
        }
        .add-cluster-card:hover { border-color: #3a7d44; background: #eaf5ec; color: #3a7d44; text-decoration: none; }
        .add-cluster-card i { font-size: 32px; margin-bottom: 8px; }
        .add-cluster-card span { font-size: 14px; font-weight: 600; }
    </style>
@endsection

@section('page-content')
    <section class="section">
        @include('components.message')
    </section>

    <section>
        <div class="cluster-grid">
            @foreach($clusters as $cluster)
                <a href="{{ url('cms/manage-product/cluster/' . $cluster->id) }}" class="cluster-card">
                    <span class="cluster-badge">
                        @if($cluster->status === 'published')
                            <span class="badge-pub">Published</span>
                        @else
                            <span class="badge-drf">Draft</span>
                        @endif
                    </span>
                    <div class="cluster-logo">
                        @if($cluster->logo_path)
                            <img src="{{ asset($cluster->logo_path) }}" alt="{{ $cluster->name }}">
                        @else
                            <i class="bi bi-buildings" style="font-size: 24px; color: #ccc;"></i>
                        @endif
                    </div>
                    <div class="cluster-name">{{ $cluster->name }}</div>
                    <div class="cluster-meta">{{ ucfirst($cluster->category ?? 'perumahan') }} · {{ $cluster->products_count }} unit</div>
                </a>
            @endforeach

            <a href="{{ url('cms/manage-product/cluster/create') }}" class="add-cluster-card">
                <i class="bi bi-plus-circle"></i>
                <span>Tambah Cluster</span>
            </a>
        </div>
    </section>
@endsection
