<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $seoMeta['title'] ?? 'ToolNest India — Indian Exam Document Preparation' }}</title>
    <meta name="description" content="{{ $seoMeta['description'] ?? 'Prepare Indian examination photos, signatures, and PDF documents accurately.' }}">
    <link rel="canonical" href="{{ $seoMeta['canonical'] ?? url()->current() }}">
    <meta property="og:title" content="{{ $seoMeta['og']['title'] ?? 'ToolNest India' }}">
    <meta property="og:description" content="{{ $seoMeta['og']['description'] ?? '' }}">
    <meta property="og:type" content="{{ $seoMeta['og']['type'] ?? 'website' }}">
    @if(!empty($seoMeta['schema_json_ld']))
        <script type="application/ld+json">{!! json_encode($seoMeta['schema_json_ld'], JSON_UNESCAPED_SLASHES) !!}</script>
    @endif
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;700&family=JetBrains+Mono:wght@400;500&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body { font-family: 'DM Sans', system-ui, sans-serif; }
        h1, h2, h3, .font-display { font-family: 'Plus Jakarta Sans', system-ui, sans-serif; }
        .font-mono { font-family: 'JetBrains Mono', monospace; font-variant-numeric: tabular-nums; }
    </style>
</head>
<body class="bg-white text-slate-900 antialiased min-h-screen flex flex-col" x-data="{ mobileNavOpen: false }">
    <header class="border-b border-slate-200 bg-white sticky top-0 z-30">
        <div class="max-w-6xl mx-auto px-6 h-16 flex items-center justify-between gap-8">
            <a href="{{ route('home') }}" class="font-display text-lg font-bold tracking-tight text-slate-900 whitespace-nowrap shrink-0">
                ToolNest India
            </a>
            <nav class="hidden md:flex items-center gap-6 text-sm font-medium text-slate-600">
                @if(isset($headerMenu) && $headerMenu->isNotEmpty())
                    @foreach($headerMenu as $item)
                        <div class="relative group">
                            <a href="{{ $item->resolvedUrl() }}" @if($item->open_in_new_tab) target="_blank" rel="noopener noreferrer" @endif class="hover:text-blue-800 whitespace-nowrap shrink-0">
                                {{ $item->label }}
                            </a>
                            @if($item->children->isNotEmpty())
                                <div class="hidden group-hover:block absolute left-0 top-full pt-2 w-48 z-40">
                                    <div class="bg-white border border-slate-200 rounded-lg py-1.5 shadow-sm">
                                        @foreach($item->children as $child)
                                            <a href="{{ $child->resolvedUrl() }}" @if($child->open_in_new_tab) target="_blank" rel="noopener noreferrer" @endif class="block px-4 py-2 text-xs text-slate-700 hover:bg-slate-50">
                                                {{ $child->label }}
                                            </a>
                                        @endforeach
                                    </div>
                                </div>
                            @endif
                        </div>
                    @endforeach
                @else
                    <a href="{{ route('exams.index') }}" class="hover:text-blue-800 whitespace-nowrap shrink-0">Exams</a>
                    <a href="{{ route('tools.index') }}" class="hover:text-blue-800 whitespace-nowrap shrink-0">25 Tools</a>
                    <a href="{{ route('cms.blog.index') }}" class="hover:text-blue-800 whitespace-nowrap shrink-0">Blog</a>
                    <a href="{{ route('pricing') }}" class="hover:text-blue-800 whitespace-nowrap shrink-0">Pricing</a>
                @endif
            </nav>
            <div class="flex items-center gap-3 shrink-0">
                <button type="button" @click="mobileNavOpen = !mobileNavOpen" class="md:hidden px-2.5 py-1.5 border border-slate-200 rounded-lg text-xs font-medium">
                    Menu
                </button>
                @auth
                    <a href="{{ route('account.dashboard') }}" class="px-4 py-2 text-xs font-semibold text-white bg-blue-800 rounded-lg hover:bg-blue-900 whitespace-nowrap shrink-0">
                        Account
                    </a>
                @else
                    <a href="{{ url('/login') }}" class="px-4 py-2 text-xs font-semibold text-white bg-blue-800 rounded-lg hover:bg-blue-900 whitespace-nowrap shrink-0">
                        Sign In
                    </a>
                @endauth
            </div>
        </div>
        <div x-show="mobileNavOpen" class="md:hidden border-t border-slate-200 bg-white px-6 py-4 space-y-2 text-sm">
            @foreach(($mobileMenu ?? collect()) as $mItem)
                <a href="{{ $mItem->resolvedUrl() }}" class="block py-1 text-slate-700">{{ $mItem->label }}</a>
            @endforeach
        </div>
    </header>

    <main class="flex-1">
        @if(session('status'))
            <div class="max-w-6xl mx-auto px-6 pt-4">
                <div class="border border-emerald-200 bg-emerald-50 text-emerald-900 px-4 py-3 rounded-lg text-sm">
                    {{ session('status') }}
                </div>
            </div>
        @endif
        @yield('content')
    </main>

    <footer class="border-t border-slate-200 bg-slate-50 mt-16">
        <div class="max-w-6xl mx-auto px-6 py-10 grid grid-cols-1 md:grid-cols-3 gap-8 text-sm text-slate-600">
            <div>
                <p class="font-display font-bold text-slate-900 mb-2">ToolNest India</p>
                <p class="text-xs leading-relaxed">Independent Indian exam document preparation and utility platform. Always verify final upload rules on official examination portals.</p>
            </div>
            <div class="space-y-1.5">
                <p class="font-semibold text-slate-900">Navigation</p>
                <div class="flex flex-wrap gap-x-4 gap-y-1 text-xs">
                    @foreach(($footerMenu ?? collect()) as $fItem)
                        <a href="{{ $fItem->resolvedUrl() }}" @if($fItem->open_in_new_tab) target="_blank" rel="noopener noreferrer" @endif class="hover:text-blue-800">{{ $fItem->label }}</a>
                    @endforeach
                </div>
            </div>
            <div class="space-y-1.5">
                <p class="font-semibold text-slate-900">Governance &amp; Policies</p>
                <div class="flex flex-wrap gap-x-4 gap-y-1 text-xs">
                    <a href="{{ route('legal.disclaimer') }}" class="hover:text-blue-800">Disclaimer</a>
                    <a href="{{ route('legal.affiliate_disclosure') }}" class="hover:text-blue-800">Affiliate Disclosure</a>
                    <a href="{{ route('legal.editorial_policy') }}" class="hover:text-blue-800">Editorial Policy</a>
                </div>
            </div>
        </div>
    </footer>
</body>
</html>
