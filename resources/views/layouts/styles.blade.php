<style>
    :root {
        --green-deep: #133c29;
        --green-forest: #1b543a;
        --green-sage: #e8f3ed;
        --pink-rose: #e05279;
        --pink-rose-hover: #c93d64;
        --pink-blush: #fce7f3;
        --pink-soft: #f9a8d4;
        --canvas-bg: #fdf9fb;
        --border-soft: rgba(224, 82, 121, 0.16);
        --font-serif: 'Cormorant Garamond', Georgia, serif;
        --font-sans: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, sans-serif;
    }

    html, body {
        max-width: 100%;
        overflow-x: hidden;
    }

    body {
        font-family: var(--font-sans);
        background-color: var(--canvas-bg);
        color: #1e293b;
    }

    h1, h2, h3, .font-serif, .editorial-heading {
        font-family: var(--font-serif);
        letter-spacing: -0.01em;
    }

    .bg-nuscape-canvas {
        background-color: var(--canvas-bg) !important;
    }

    .bg-nuscape {
        background: linear-gradient(135deg, var(--green-deep), var(--green-forest)) !important;
    }

    .text-nuscape {
        color: var(--green-deep) !important;
    }

    .text-pink-rose {
        color: var(--pink-rose) !important;
    }

    .navbar-glass {
        background: linear-gradient(180deg, rgba(19, 60, 41, 0.76) 0%, rgba(19, 60, 41, 0) 100%);
        border-bottom: 1px solid rgba(252, 231, 243, 0.2);
        transition: background-color 0.3s ease, backdrop-filter 0.3s ease;
    }

    .navbar-glass.navbar-scrolled {
        background: rgba(19, 60, 41, 0.95);
        backdrop-filter: blur(12px);
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.15);
    }

    .brand-emblem {
        width: 36px;
        height: 36px;
        border-radius: 50%;
        border: 1.5px solid var(--pink-soft);
        background: rgba(252, 231, 243, 0.14);
        color: var(--pink-blush);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 1.05rem;
        flex-shrink: 0;
    }

    .brand-title {
        font-family: var(--font-serif);
        font-weight: 700;
        letter-spacing: 0.18em;
        font-size: 1.2rem;
        color: #ffffff;
    }

    .brand-subtitle {
        font-size: 0.58rem;
        letter-spacing: 0.25em;
        color: var(--pink-soft);
        font-weight: 600;
    }

    .nav-editorial {
        font-size: 0.9rem;
        font-weight: 500;
        color: rgba(255, 255, 255, 0.86) !important;
        transition: color 0.2s ease;
    }

    .nav-editorial:hover,
    .nav-editorial.active {
        color: var(--pink-soft) !important;
    }

    .btn-icon-glass {
        width: 36px;
        height: 36px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        color: #ffffff;
        background: rgba(255, 255, 255, 0.12);
        border: 1px solid rgba(252, 231, 243, 0.28);
    }

    .btn-icon-glass:hover {
        background: var(--pink-rose);
        border-color: var(--pink-rose);
        color: #ffffff;
    }

    .btn-pink-pill,
    .btn-pink {
        background-color: var(--pink-rose);
        border: 1px solid var(--pink-rose);
        color: #ffffff !important;
        border-radius: 50rem;
        font-weight: 600;
        transition: all 0.2s ease;
    }

    .btn-pink-pill:hover,
    .btn-pink:hover {
        background-color: var(--pink-rose-hover);
        border-color: var(--pink-rose-hover);
        color: #ffffff !important;
        transform: translateY(-1px);
        box-shadow: 0 8px 20px rgba(224, 82, 121, 0.25);
    }

    .btn-blush-pill {
        background-color: var(--pink-blush);
        border: 1px solid rgba(255, 255, 255, 0.65);
        color: var(--green-deep) !important;
        border-radius: 50rem;
        font-weight: 600;
        padding: 0.65rem 1.75rem;
        transition: all 0.2s ease;
    }

    .btn-blush-pill:hover {
        background-color: #ffffff;
        color: var(--pink-rose) !important;
        transform: translateY(-2px);
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.18);
    }

    .btn-outline-blush {
        border: 1px solid rgba(252, 231, 243, 0.55);
        color: var(--pink-blush) !important;
    }

    .btn-outline-blush:hover {
        background-color: var(--pink-blush);
        color: var(--green-deep) !important;
    }

    .btn-nuscape,
    .btn-success {
        background-color: var(--green-deep) !important;
        border-color: var(--green-deep) !important;
        color: #ffffff !important;
        font-weight: 600;
        border-radius: 0.65rem;
        transition: all 0.2s ease;
    }

    .btn-nuscape:hover,
    .btn-success:hover {
        background-color: var(--green-forest) !important;
        border-color: var(--green-forest) !important;
        color: #ffffff !important;
        transform: translateY(-1px);
    }

    .btn-primary {
        background-color: var(--pink-rose) !important;
        border-color: var(--pink-rose) !important;
        color: #ffffff !important;
        font-weight: 600;
        border-radius: 0.65rem;
    }

    .btn-primary:hover {
        background-color: var(--pink-rose-hover) !important;
        border-color: var(--pink-rose-hover) !important;
    }

    .btn-outline-nuscape,
    .btn-outline-success {
        border-color: var(--green-deep) !important;
        color: var(--green-deep) !important;
        font-weight: 600;
    }

    .btn-outline-nuscape:hover,
    .btn-outline-success:hover {
        background-color: var(--green-deep) !important;
        color: #ffffff !important;
    }

    .hero-elevate {
        position: relative;
        min-height: 92vh;
        padding-top: 7.5rem;
        padding-bottom: 3.5rem;
        background:
            linear-gradient(180deg, rgba(15, 46, 32, 0.35) 0%, rgba(15, 46, 32, 0.2) 50%, rgba(19, 60, 41, 0.65) 100%),
            url('{{ asset('images/hero-bg.png') }}') center/cover no-repeat;
        color: #ffffff;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
    }

    .hero-elevate-title {
        font-family: var(--font-serif);
        font-size: clamp(2.6rem, 5.2vw, 4.5rem);
        font-weight: 600;
        line-height: 1.08;
        text-shadow: 0 4px 24px rgba(0, 0, 0, 0.25);
    }

    .hero-elevate-subtitle {
        font-size: 1.02rem;
        color: rgba(252, 231, 243, 0.92);
        max-width: 540px;
        margin: 0 auto;
        line-height: 1.6;
    }

    .glass-search-bar {
        background: rgba(25, 38, 32, 0.62);
        backdrop-filter: blur(18px);
        -webkit-backdrop-filter: blur(18px);
        border: 1px solid rgba(252, 231, 243, 0.32);
        border-radius: 50rem;
        padding: 0.85rem 0.9rem 0.85rem 2.1rem;
        box-shadow: 0 20px 45px rgba(0, 0, 0, 0.3);
        max-width: 960px;
        margin: 0 auto;
    }

    .glass-search-label {
        font-size: 0.74rem;
        text-transform: uppercase;
        letter-spacing: 0.12em;
        color: var(--pink-soft);
        font-weight: 700;
        display: block;
        margin-bottom: 3px;
    }

    .glass-search-input,
    .glass-search-select {
        background: transparent !important;
        border: none !important;
        color: #ffffff !important;
        font-size: 1.05rem;
        font-weight: 500;
        padding: 0 !important;
        box-shadow: none !important;
    }

    .glass-search-input::placeholder {
        color: rgba(255, 255, 255, 0.75);
    }

    .glass-search-select option {
        background-color: var(--green-deep);
        color: #ffffff;
    }

    .glass-search-bar .btn-pink-pill {
        padding: 0.9rem 1.75rem;
        font-size: 1.05rem;
    }

    .search-divider {
        border-right: 1px solid rgba(252, 231, 243, 0.22);
    }

    .hero-dest-card {
        position: relative;
        display: block;
        height: 225px;
        border-radius: 1.15rem;
        overflow: hidden;
        border: 1px solid rgba(252, 231, 243, 0.28);
        box-shadow: 0 12px 28px rgba(0, 0, 0, 0.28);
        text-decoration: none;
        transition: transform 0.28s ease, box-shadow 0.28s ease, border-color 0.28s ease;
    }

    .hero-dest-card:hover {
        transform: translateY(-6px);
        border-color: var(--pink-soft);
        box-shadow: 0 18px 36px rgba(224, 82, 121, 0.3);
    }

    .hero-dest-card img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.45s ease;
    }

    .hero-dest-card:hover img {
        transform: scale(1.07);
    }

    .hero-dest-overlay {
        position: absolute;
        inset: 0;
        background: linear-gradient(180deg, rgba(0, 0, 0, 0.05) 35%, rgba(19, 60, 41, 0.92) 100%);
        padding: 0.9rem;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
    }

    .hero-dest-title {
        font-family: var(--font-serif);
        font-size: 1.12rem;
        font-weight: 700;
        color: #ffffff;
        line-height: 1.15;
        margin-bottom: 2px;
    }

    .hero-dest-loc {
        font-size: 0.72rem;
        color: var(--pink-soft);
        display: block;
    }

    .card {
        border: 1px solid var(--border-soft) !important;
        border-radius: 1.15rem !important;
        box-shadow: 0 10px 28px rgba(19, 60, 41, 0.04);
    }

    .card-destination {
        overflow: hidden;
        transition: transform 0.25s ease, box-shadow 0.25s ease, border-color 0.25s ease;
    }

    .card-destination:hover {
        transform: translateY(-4px);
        border-color: var(--pink-soft) !important;
        box-shadow: 0 16px 34px rgba(224, 82, 121, 0.12) !important;
    }

    .card-destination img {
        height: 210px;
        object-fit: cover;
    }

    .badge-pink-soft {
        background-color: var(--pink-blush) !important;
        color: var(--pink-rose) !important;
        font-weight: 600;
    }

    .badge-green-soft {
        background-color: var(--green-sage) !important;
        color: var(--green-deep) !important;
        font-weight: 600;
    }

    .form-control,
    .form-select {
        border-radius: 0.7rem;
        border-color: rgba(19, 60, 41, 0.16);
    }

    .form-control:focus,
    .form-select:focus {
        border-color: var(--pink-rose);
        box-shadow: 0 0 0 0.22rem rgba(224, 82, 121, 0.16);
    }

    .table thead th {
        background-color: #fdf2f6;
        color: var(--green-deep);
        font-size: 0.78rem;
        text-transform: uppercase;
        letter-spacing: 0.06em;
        font-weight: 700;
        border-bottom: 1px solid var(--border-soft);
        padding-top: 0.85rem;
        padding-bottom: 0.85rem;
    }

    .table tbody td {
        border-bottom-color: rgba(19, 60, 41, 0.06);
        vertical-align: middle;
    }

    .pagination {
        gap: 0.35rem;
        margin-bottom: 0;
    }

    .page-link {
        border-radius: 0.6rem !important;
        border: 1px solid var(--border-soft);
        color: var(--green-deep);
        font-weight: 600;
    }

    .page-link:hover {
        background-color: var(--pink-blush);
        border-color: var(--pink-soft);
        color: var(--pink-rose);
    }

    .page-item.active .page-link {
        background-color: var(--pink-rose) !important;
        border-color: var(--pink-rose) !important;
        color: #ffffff !important;
    }

    .nuscape-pagination nav .d-sm-none {
        display: none !important;
    }

    .nuscape-pagination nav .d-none.d-sm-flex {
        display: flex !important;
        flex-direction: column;
        align-items: center;
        gap: 0.65rem;
        width: 100%;
    }

    .nuscape-pagination p {
        margin-bottom: 0;
    }

    @media (min-width: 576px) {
        .nuscape-pagination nav .d-none.d-sm-flex {
            flex-direction: row;
            justify-content: space-between !important;
        }
    }

    .user-sidebar-link {
        color: #334155;
        font-weight: 500;
        border-radius: 0.75rem !important;
        padding: 0.65rem 0.9rem;
        margin-bottom: 0.25rem;
        transition: all 0.2s ease;
    }

    .user-sidebar-link:hover {
        background-color: var(--pink-blush);
        color: var(--pink-rose);
    }

    .user-sidebar-link.active {
        background: linear-gradient(135deg, var(--pink-rose), #ec6a8c) !important;
        color: #ffffff !important;
        font-weight: 600;
        box-shadow: 0 6px 16px rgba(224, 82, 121, 0.25);
    }

    .admin-sidebar {
        width: 265px;
        background: linear-gradient(180deg, #0f3122 0%, var(--green-deep) 65%, #174932 100%);
        border-right: 1px solid rgba(252, 231, 243, 0.14);
    }

    .admin-nav-link {
        color: rgba(255, 255, 255, 0.82) !important;
        border-radius: 0.75rem !important;
        padding: 0.65rem 0.95rem;
        font-size: 0.92rem;
        font-weight: 500;
        transition: all 0.2s ease;
    }

    .admin-nav-link:hover {
        background-color: rgba(252, 231, 243, 0.12);
        color: var(--pink-soft) !important;
    }

    .admin-nav-link.active {
        background: linear-gradient(135deg, var(--pink-rose), #ec6a8c) !important;
        color: #ffffff !important;
        font-weight: 600;
        box-shadow: 0 6px 18px rgba(224, 82, 121, 0.35);
    }

    .admin-topbar {
        background-color: #ffffff;
        border-bottom: 1px solid var(--border-soft);
    }

    .footer-nuscape {
        background: linear-gradient(135deg, #0e2e1f 0%, var(--green-deep) 100%);
    }

    #map, #detail-map, #admin-map {
        height: 380px;
        width: 100%;
        border-radius: 1rem;
        z-index: 1;
    }

    @media (max-width: 767.98px) {
        .glass-search-bar {
            border-radius: 1.5rem;
            padding: 1rem;
        }
        .search-divider {
            border-right: none;
            border-bottom: 1px solid rgba(252, 231, 243, 0.2);
            padding-bottom: 0.65rem;
            margin-bottom: 0.65rem;
        }
    }

    .badge-report-pending {
        background-color: #fef3c7;
        color: #92400e;
        border: 1px solid #fde68a;
    }
    .badge-report-process {
        background-color: #e0f2fe;
        color: #075985;
        border: 1px solid #bae6fd;
    }
    .badge-report-done {
        background-color: #dcfce7;
        color: #166534;
        border: 1px solid #bbf7d0;
    }
    .badge-report-rejected {
        background-color: #ffe4e6;
        color: #9f1239;
        border: 1px solid #fecdd3;
    }
</style>
