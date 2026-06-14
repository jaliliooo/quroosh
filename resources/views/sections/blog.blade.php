@extends('layout.main')
@section('title', 'Blog')
@section('content')
<style>
    .blog-widget {
    background: #fff;
    border-radius: 12px;
    overflow: hidden;
    height: 100%;
    box-shadow: 0 5px 20px rgba(0,0,0,.08);
    transition: .3s;
}

.blog-widget:hover {
    transform: translateY(-5px);
}

.blog-media {
    position: relative;
}

.blog-media img {
    width: 100%;
    display: block;
}

.blog-media .badge {
    position: absolute;
    top: 15px;
    left: 15px;
    z-index: 2;
    background: #fff;
    color: #222;
    padding: 6px 12px;
    font-size: 12px;
}

.blog-caption {
    padding: 25px;
}

.blog-caption h3 {
    margin-bottom: 5px;
    line-height: 1.4;
}

.blog-caption h3 a {
    color: #222;
}

.blog-caption .descriptions {
    margin-bottom: 5px;
    color: #666;
    line-height: 1.7;
    min-height: 80px;
}



.author-info {
    text-align: right;
}

.auth-name {
    display: block;
    font-size: 14px;
}

.date {
    font-size: 13px;
    color: #888;
}

.blog-btn {
    display: inline-flex;
    align-items: center;
    gap: 8px;
}
    </style>
    <!--<< Breadcrumb Section Start >>-->
    <div class="breadcrumb-wrapper bg-cover">
        <div class="border-shape">
            <img data-src="{{ asset('assets/img/element.png') }}" >
        </div>
        <div class="line-shape">
            <img data-src="{{ asset('assets/img/line-element.png') }}" >
        </div>
        <div class="container">
            <div class="page-heading">
                <h1 class="wow fadeInUp" data-wow-delay=".3s">{{ trans('general.blog') }}</h1>
                <ul class="breadcrumb-items wow fadeInUp" data-wow-delay=".5s">
                    <li>
                        <a href="{{ route('home') }}">
                            {{ trans('general.home') }}
                        </a>
                    </li>
                    <li>
                        <i class="fas fa-chevron-{{ app()->getLocale() == 'ar' ? 'left' : 'right' }}"></i>
                    </li>
                    <li>
                        {{ trans('general.blog') }}
                    </li>
                </ul>
            </div>
        </div>
    </div>
    <!-- News Section Start -->
    <section class="news-section-4 fix section-padding">
        <div class="container">
            <div class="row g-4">
    @foreach($posts as $post)
        <div class="col-xl-3 col-lg-6 col-md-6 wow fadeInUp" data-wow-delay=".3s">
            <div class="blog-widget">
                <div class="blog-widget-inner">

                    <div class="blog-media">
                        @if($post->category)
                            <span class="badge">
                                {{ $post->category->name }}
                            </span>
                        @endif

                        <a href="{{ route('blog.details', $post->slug) }}">
                            <img
                                src="{{ Voyager::image($post->thumbnail('cropped')) }}"
                                alt="{{ $post->getTranslatedAttribute('title') }}"
                                style="height:240px;width:100%;object-fit:cover;">
                        </a>
                    </div>

                    <div class="blog-caption">
                        <h3 style="font-size:1.17em;font-weight: bold;">
                            <a href="{{ route('blog.details', $post->slug) }}"
                               class="short_description">
                                {{ $post->getTranslatedAttribute('title') }}
                            </a>
                        </h3>

                        <p class="descriptions">
                            {{ Str::limit(strip_tags($post->getTranslatedAttribute('excerpt') ?? $post->body), 120) }}
                        </p>

                        <div class="blog-lbl-row d-flex align-items-center justify-content-between">

                            <a class="btn-secondary gt-btn"
                               href="{{ route('blog.details', $post->slug) }}">
                                {{ trans('general.read-more') }}

                                <svg xmlns="http://www.w3.org/2000/svg"
                                     width="6"
                                     height="10"
                                     viewBox="0 0 6 10"
                                     fill="none">
                                    <path d="M1 1L5 5L1 9"
                                          stroke="currentColor"
                                          stroke-width="1.5"
                                          stroke-linecap="round"
                                          stroke-linejoin="round"/>
                                </svg>
                            </a>

                            <div class="author-info">
                                <strong class="auth-name" style="color:#222;">
                                    {{ $post->author->name ?? 'Admin' }},
                                </strong>

                                <span class="date">
                                    {{ $post->created_at->format('d M, Y') }}
                                </span>
                            </div>

                        </div>
                    </div>

                </div>
            </div>
        </div>
    @endforeach
</div>
            <div class="page-nav-wrap pt-5 text-center wow fadeInUp" data-wow-delay=".3s">
                {!! $posts->links()  !!}
            </div>
        </div>
    </section>

@endsection
