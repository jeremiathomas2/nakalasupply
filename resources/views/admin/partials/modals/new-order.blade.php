{{-- Quick action: create a manual order. --}}
<x-admin.modal id="m-new-order" title="mNewOrder" size="lg">
  <form class="modal-form" data-modal-form>
    <div class="field">
      <label data-i18n="mCustomer">Customer name</label>
      <input type="text" name="customer" autocomplete="off" placeholder="e.g. Asha Juma">
    </div>
    <div class="field-2">
      <div class="field">
        <label data-i18n="mEmail">Email</label>
        <input type="email" name="email" autocomplete="off" placeholder="name@example.com">
      </div>
      <div class="field">
        <label data-i18n="mPhone">Phone</label>
        <input type="tel" name="phone" autocomplete="off" placeholder="+255 …">
      </div>
    </div>
    <div class="field-2">
      <div class="field">
        <label data-i18n="mBook">Publication</label>
        <input type="text" name="book" autocomplete="off" data-i18n-ph="mBookPh" placeholder="Title or ISBN">
      </div>
      <div class="field">
        <label data-i18n="mQty">Quantity</label>
        <input type="number" name="qty" min="1" value="1">
      </div>
    </div>
    <div class="field">
      <label data-i18n="mNotes">Notes</label>
      <textarea name="notes" data-i18n-ph="mNotesPh" placeholder="Delivery instructions, coupon…"></textarea>
    </div>
    <p class="modal-note" data-i18n="mDemoNote">Demo form — no records are created.</p>
    <div class="modal-foot">
      <button type="button" class="pill" data-modal-close data-i18n="mCancel">Cancel</button>
      <button type="submit" class="pill solid" data-i18n="mCreateOrder">Create order</button>
    </div>
  </form>
</x-admin.modal>
