@props(['id', 'title', 'size' => 'md'])

{{-- Reusable admin modal shell: overlay + scrim + dialog. Toggled by window.NS-ui JS. --}}
<div class="overlay center" id="{{ $id }}" aria-hidden="true" role="dialog" aria-modal="true" aria-labelledby="{{ $id }}-title">
  <div class="modal-scrim" data-modal-close></div>
  <div class="modal" data-size="{{ $size }}">
    <div class="modal-head">
      <h2 id="{{ $id }}-title" data-i18n="{{ $title }}">{{ $title }}</h2>
      <button class="icon-btn" type="button" data-modal-close aria-label="Close" data-i18n-aria="mClose">
        <svg class="i" viewBox="0 0 24 24"><path d="M6 6l12 12M18 6L6 18"/></svg>
      </button>
    </div>
    {{ $slot }}
  </div>
</div>
