<nav>
    @if(auth()->user()->isAdmin())
        <div class="nav-brand">{{ brand() }} | <span>{{ t('لوحة المدير') }}</span></div>
    @else
        <div class="nav-brand">{{ brand() }}</div>
    @endif
    <div class="nav-links">
        @if(auth()->user()->isAdmin())
            <a href="{{ route('voucher.index') }}" class="{{ ($active ?? '') === 'voucher.index' ? 'active' : '' }}">{{ t('سند جديد') }}</a>
            <a href="{{ route('voucher.history') }}" class="{{ ($active ?? '') === 'voucher.history' ? 'active' : '' }}">{{ t('سنداتي') }}</a>
            <a href="{{ route('tasks.index') }}" class="{{ ($active ?? '') === 'tasks.index' ? 'active' : '' }}">{{ t('المهام') }}</a>
            <a href="{{ route('admin.vouchers') }}" class="{{ ($active ?? '') === 'admin.vouchers' ? 'active' : '' }}">{{ t('السندات العامة') }}</a>
            <a href="{{ route('admin.dashboard') }}" class="{{ ($active ?? '') === 'admin.dashboard' ? 'active' : '' }}">{{ t('المستخدمين') }}</a>
        @else
            <a href="{{ route('voucher.index') }}" class="{{ ($active ?? '') === 'voucher.index' ? 'active' : '' }}">{{ t('سند جديد') }}</a>
            <a href="{{ route('voucher.history') }}" class="{{ ($active ?? '') === 'voucher.history' ? 'active' : '' }}">{{ t('سنداتي') }}</a>
            <a href="{{ route('tasks.index') }}" class="{{ ($active ?? '') === 'tasks.index' ? 'active' : '' }}">{{ t('المهام') }}</a>
        @endif
    </div>
    <div class="nav-user">
        @include('partials.locale-switcher')
        <span>{{ auth()->user()->name }}</span>
        <form method="POST" action="{{ route('logout') }}" style="display:inline;">
            @csrf
            <button type="submit" class="btn-logout">{{ t('خروج') }}</button>
        </form>
    </div>
</nav>
