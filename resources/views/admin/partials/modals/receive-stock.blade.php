{{-- Quick action: receive stock into a warehouse. --}}
<x-admin.modal id="m-receive-stock" title="mReceiveStock" size="md">
  <form class="modal-form" data-modal-form>
    <div class="field">
      <label data-i18n="mBookOrSku">Publication or SKU</label>
      <input type="text" name="book" autocomplete="off" data-i18n-ph="mBookOrSkuPh" placeholder="Title or SKU">
    </div>
    <div class="field-2">
      <div class="field">
        <label data-i18n="mQtyReceived">Quantity received</label>
        <input type="number" name="qty" min="1" value="1">
      </div>
      <div class="field">
        <label data-i18n="mWarehouse">Warehouse</label>
        <input type="text" name="warehouse" autocomplete="off" placeholder="WH-MAIN">
      </div>
    </div>
    <p class="modal-note" data-i18n="mDemoNote">Demo form — no records are created.</p>
    <div class="modal-foot">
      <button type="button" class="pill" data-modal-close data-i18n="mCancel">Cancel</button>
      <button type="submit" class="pill solid" data-i18n="mReceive">Receive stock</button>
    </div>
  </form>
</x-admin.modal>
