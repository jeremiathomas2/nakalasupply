{{-- Quick action: add a new publication to the catalogue. --}}
<x-admin.modal id="m-add-book" title="mAddBook" size="lg">
  <form class="modal-form" data-modal-form>
    <div class="field">
      <label data-i18n="mTitle">Title</label>
      <input type="text" name="title" autocomplete="off" placeholder="Book title">
    </div>
    <div class="field-2">
      <div class="field">
        <label data-i18n="mSku">SKU</label>
        <input type="text" name="sku" autocomplete="off" placeholder="NS-BK-0000">
      </div>
      <div class="field">
        <label data-i18n="mPrice">Price (TZS)</label>
        <input type="number" name="price" min="0" step="100" placeholder="0">
      </div>
    </div>
    <div class="field-2">
      <div class="field">
        <label data-i18n="mStock">Opening stock</label>
        <input type="number" name="stock" min="0" value="0">
      </div>
      <div class="field">
        <label data-i18n="mStatus">Status</label>
        <select name="status">
          <option value="published" data-i18n="mPublished">Published</option>
          <option value="draft" data-i18n="mDraft">Draft</option>
        </select>
      </div>
    </div>
    <p class="modal-note" data-i18n="mDemoNote">Demo form — no records are created.</p>
    <div class="modal-foot">
      <button type="button" class="pill" data-modal-close data-i18n="mCancel">Cancel</button>
      <button type="submit" class="pill solid" data-i18n="mSaveBook">Save publication</button>
    </div>
  </form>
</x-admin.modal>
