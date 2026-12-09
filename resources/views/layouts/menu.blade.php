<div class="menu-inner">
    <a class="brand" href="{{ route('dashboard') }}">
        <span class="brand-icon" aria-hidden="true">
            <svg viewBox="0 0 48 48" width="42" height="42">
                <rect x="4" y="6" width="28" height="36" rx="3" fill="#ffffff"/>
                <rect x="4" y="6" width="8" height="36" rx="2" fill="#ffc107"/>
                <path d="M16 16h12M16 22h12M16 28h8" stroke="#1565c0" stroke-width="2" stroke-linecap="round"/>
                <path d="M30 28l12-5-2 14-7-2 3-3z" fill="#4fc3f7" stroke="#0d47a1" stroke-width="1.2"/>
            </svg>
        </span>
        <span>
            <strong class="brand-name">MUNDO PAPEL</strong>
            <small>Gestión de papelería</small>
        </span>
    </a>

    <nav class="menu-nav" aria-label="Principal">
        <a class="menu-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}" @if (! empty($cerrarMenu)) data-bs-dismiss="offcanvas" @endif>
            <i class="bi bi-grid-1x2-fill"></i>
            <span>Panel principal</span>
        </a>
        <a class="menu-link {{ request()->routeIs('productos.*') ? 'active' : '' }}" href="{{ route('productos.index') }}" @if (! empty($cerrarMenu)) data-bs-dismiss="offcanvas" @endif>
            <i class="bi bi-box-seam"></i>
            <span>Productos</span>
        </a>
        <a class="menu-link {{ request()->routeIs('categorias.*') ? 'active' : '' }}" href="{{ route('categorias.index') }}" @if (! empty($cerrarMenu)) data-bs-dismiss="offcanvas" @endif>
            <i class="bi bi-tags"></i>
            <span>Categorías</span>
        </a>
    </nav>

    <p class="menu-foot">Útiles escolares en un solo lugar.</p>
</div>
