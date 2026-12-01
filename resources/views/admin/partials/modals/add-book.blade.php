{{-- Create / edit a publication. Submitted via JS to admin.catalogue.store|update. --}}
<x-admin.modal id="m-add-book" title="mAddBook" size="lg">
  <form class="modal-form" data-catalogue-form novalidate>
    <input type="hidden" name="id">
    <div class="field">
      <label data-i18n="mTitle">Title</label>
      <input type="text" name="title" required maxlength="255" autocomplete="off" placeholder="Book title">
    </div>
    <div class="field-2">
      <div class="field">
        <label data-i18n="mSubtitle">Subtitle</label>
        <input type="text" name="subtitle" maxlength="255" autocomplete="off">
      </div>
      <div class="field">
        <label data-i18n="mLanguage">Language</label>
        <input type="text" name="language" maxlength="64" autocomplete="off" placeholder="English">
      </div>
    </div>
    <div class="field-2">
      <div class="field">
        <label data-i18n="mSku">SKU</label>
        <input type="text" name="sku" required maxlength="64" autocomplete="off" placeholder="NS-BK-0000">
      </div>
      <div class="field">
        <label data-i18n="mIsbn">ISBN</label>
        <input type="text" name="isbn" maxlength="20" autocomplete="off">
      </div>
    </div>
    <div class="field-3">
      <div class="field">
        <label data-i18n="mAuthor">Author</label>
        <select name="author_id"></select>
      </div>
      <div class="field">
        <label data-i18n="mCategory">Category</label>
        <select name="category_id"></select>
      </div>
      <div class="field">
        <label data-i18n="mPublisher">Publisher</label>
        <select name="publisher_id"></select>
      </div>
    </div>
    <div class="field-3">
      <div class="field">
        <label data-i18n="mPrice">Price (TZS)</label>
        <input type="number" name="price" min="0" step="100" required placeholder="0">
      </div>
      <div class="field">
        <label data-i18n="mSalePrice">Sale price (TZS)</label>
        <input type="number" name="sale_price" min="0" step="100" placeholder="0">
      </div>
      <div class="field">
        <label data-i18n="mCostPrice">Cost price (TZS)</label>
        <input type="number" name="cost_price" min="0" step="100" placeholder="0">
      </div>
    </div>
    <div class="field-3">
      <div class="field">
        <label data-i18n="mStock">Opening stock</label>
        <input type="number" name="stock" min="0" value="0">
      </div>
      <div class="field">
        <label data-i18n="mStatus">Status</label>
        <select name="status"></select>
      </div>
      <div class="field">
        <label data-i18n="mAvailability">Availability</label>
        <select name="availability"></select>
      </div>
    </div>
    <div class="field">
      <label data-i18n="mDescription">Description</label>
      <textarea name="description" maxlength="5000" rows="3"></textarea>
    </div>
    <div class="field">
      <label data-i18n="mCoverImages">Cover images</label>
      <div class="covers">
        <div class="cover-slot">
          <span class="cover-cap" data-i18n="mFrontImage">Front cover</span>
          <div class="cover-thumb" data-img-preview="front" hidden><img alt="" data-img-thumb="front"></div>
          <input type="text" name="front_image_url" maxlength="2048" autocomplete="off" placeholder="https://…" data-img-url="front">
          <label class="cover-pick">
            <input type="file" name="front_image_file" accept="image/png,image/jpeg,image/webp,image/gif" data-img-file="front">
            <span class="cover-pick-btn" data-i18n="mImport">Import</span>
            <span class="cover-pick-name" data-img-name="front" data-i18n="mNoFile">No file chosen</span>
          </label>
        </div>
        <div class="cover-slot">
          <span class="cover-cap" data-i18n="mBackImage">Back cover</span>
          <div class="cover-thumb" data-img-preview="back" hidden><img alt="" data-img-thumb="back"></div>
          <input type="text" name="back_image_url" maxlength="2048" autocomplete="off" placeholder="https://…" data-img-url="back">
          <label class="cover-pick">
            <input type="file" name="back_image_file" accept="image/png,image/jpeg,image/webp,image/gif" data-img-file="back">
            <span class="cover-pick-btn" data-i18n="mImport">Import</span>
            <span class="cover-pick-name" data-img-name="back" data-i18n="mNoFile">No file chosen</span>
          </label>
        </div>
      </div>
    </div>
    <div class="field">
      <label data-i18n="mFlags">Flags</label>
      <div class="flags">
        <label class="check"><input type="checkbox" name="is_featured" value="1"><span data-i18n="mFeatured">Featured</span></label>
        <label class="check"><input type="checkbox" name="is_bestseller" value="1"><span data-i18n="mBestseller">Bestseller</span></label>
        <label class="check"><input type="checkbox" name="is_new_arrival" value="1"><span data-i18n="mNewArrival">New arrival</span></label>
      </div>
    </div>
    <p class="modal-note cat-error" data-cat-error hidden></p>
    <div class="modal-foot">
      <button type="button" class="pill" data-modal-close data-i18n="mCancel">Cancel</button>
      <button type="submit" class="pill solid" data-i18n="mSaveBook">Save publication</button>
    </div>
  </form>
</x-admin.modal>
