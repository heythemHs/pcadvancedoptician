<div class="pcadvancedoptician" data-base-price="{$pcadvopt_product_price|escape:'html'}">
  <h3 class="pcadvancedoptician__title">{$pcadvopt_title|escape:'html'}</h3>
  <p class="pcadvancedoptician__description">{$pcadvopt_description|escape:'html'}</p>

  <form id="pcadvancedoptician-form" enctype="multipart/form-data" data-action="{$pcadvopt_action|escape:'html'}">
    <input type="hidden" name="product_id" value="{$pcadvopt_product_id|escape:'html'}" />

    <div class="pcadvancedoptician__steps">
      <div class="pcadvancedoptician__step" data-step="1">
        <h4>Step 1: Lens type selection</h4>
        <div class="pcadvancedoptician__options">
          {foreach from=$pcadvopt_lens_types item=option}
            <label class="pcadvancedoptician__option">
              <input type="radio" name="lens_type_id" value="{$option.id_option}" data-price="{$option.price}" />
              <span>{$option.name|escape:'html'}</span>
            </label>
          {/foreach}
        </div>
      </div>

      <div class="pcadvancedoptician__step" data-step="2">
        <h4>Step 2: Lens thickness / index</h4>
        <div class="pcadvancedoptician__options">
          {foreach from=$pcadvopt_lens_indexes item=option}
            <label class="pcadvancedoptician__option">
              <input type="radio" name="lens_index_id" value="{$option.id_option}" data-price="{$option.price}" />
              <span>{$option.name|escape:'html'}</span>
            </label>
          {/foreach}
        </div>
      </div>

      <div class="pcadvancedoptician__step" data-step="3">
        <h4>Step 3: Lens treatments options</h4>
        <div class="pcadvancedoptician__options">
          {foreach from=$pcadvopt_treatments item=option}
            <label class="pcadvancedoptician__option">
              <input type="checkbox" name="treatment_ids[]" value="{$option.id_option}" data-price="{$option.price}" />
              <span>{$option.name|escape:'html'}</span>
            </label>
          {/foreach}
        </div>
      </div>

      <div class="pcadvancedoptician__step" data-step="4">
        <h4>Step 4: Lens coloration</h4>
        <div class="pcadvancedoptician__options">
          {foreach from=$pcadvopt_colors item=option}
            <label class="pcadvancedoptician__option">
              <input type="radio" name="color_id" value="{$option.id_option}" data-price="{$option.price}" />
              <span>{$option.name|escape:'html'}</span>
            </label>
          {/foreach}
        </div>
      </div>

      <div class="pcadvancedoptician__step" data-step="5">
        <h4>Step 5: Graduation input</h4>
        <div class="pcadvancedoptician__graduation">
          <div class="pcadvancedoptician__eye">
            <h5>OD</h5>
            <input type="text" name="graduation[od][sphere]" placeholder="Sphere" />
            <input type="text" name="graduation[od][cylinder]" placeholder="Cylinder" />
            <input type="text" name="graduation[od][axis]" placeholder="Axis" />
            <input type="text" name="graduation[od][addition]" placeholder="Addition" />
            <input type="text" name="graduation[od][pupillary_distance]" placeholder="Pupillary distance" />
          </div>
          <div class="pcadvancedoptician__eye">
            <h5>OG</h5>
            <input type="text" name="graduation[og][sphere]" placeholder="Sphere" />
            <input type="text" name="graduation[og][cylinder]" placeholder="Cylinder" />
            <input type="text" name="graduation[og][axis]" placeholder="Axis" />
            <input type="text" name="graduation[og][addition]" placeholder="Addition" />
            <input type="text" name="graduation[og][pupillary_distance]" placeholder="Pupillary distance" />
          </div>
        </div>
        <div class="pcadvancedoptician__upload">
          <label>Prescription image (optional)
            <input type="file" name="prescription" />
          </label>
          <input type="text" name="prescription_alt" placeholder="Image alt text" />
        </div>
      </div>
    </div>

    <div class="pcadvancedoptician__summary">
      <div class="pcadvancedoptician__price">Final price: <span id="pcadvancedoptician-price">{$pcadvopt_product_price|escape:'html'}</span></div>
      <button type="submit" class="btn btn-primary">Acquire</button>
    </div>
  </form>
</div>
