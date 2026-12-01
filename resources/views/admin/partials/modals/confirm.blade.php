{{-- Reusable confirmation dialog for destructive admin actions. --}}
<x-admin.modal id="m-confirm" title="mConfirmTitle" size="md">
  <p class="confirm-text" id="m-confirm-text"></p>
  <div class="modal-foot">
    <button type="button" class="pill" data-modal-close data-i18n="mCancel">Cancel</button>
    <button type="button" class="pill solid danger" id="m-confirm-ok" data-i18n="mDelete">Delete</button>
  </div>
</x-admin.modal>
