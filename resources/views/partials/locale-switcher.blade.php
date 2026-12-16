@php($currentLocale = app()->getLocale())
<div class="lang-switch {{ $light ?? false ? 'lang-switch-light' : '' }}" role="group" aria-label="{{ t('اللغة') }}">
    <a href="{{ route('locale.switch', 'ar') }}" class="{{ $currentLocale === 'ar' ? 'active' : '' }}" lang="ar">العربية</a>
    <a href="{{ route('locale.switch', 'en') }}" class="{{ $currentLocale === 'en' ? 'active' : '' }}" lang="en">English</a>
</div>
