{{-- Quick action: assign a courier / driver to an order. --}}
<x-admin.modal id="m-assign-courier" title="mAssignCourier" size="md">
  <form class="modal-form" data-modal-form>
    <div class="field">
      <label data-i18n="mOrderNo">Order number</label>
      <input type="text" name="order" autocomplete="off" placeholder="NS-ORD-0000">
    </div>
    <div class="field-2">
      <div class="field">
        <label data-i18n="mCourier">Courier</label>
        <input type="text" name="courier" autocomplete="off" data-i18n-ph="mCourierPh" placeholder="Driver or fleet">
      </div>
      <div class="field">
        <label data-i18n="mZone">Zone / city</label>
        <input type="text" name="zone" autocomplete="off" placeholder="Dar es Salaam">
      </div>
    </div>
    <p class="modal-note" data-i18n="mDemoNote">Demo form — no records are created.</p>
    <div class="modal-foot">
      <button type="button" class="pill" data-modal-close data-i18n="mCancel">Cancel</button>
      <button type="submit" class="pill solid" data-i18n="mAssign">Assign courier</button>
    </div>
  </form>
</x-admin.modal>
