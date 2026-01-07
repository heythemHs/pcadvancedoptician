document.addEventListener('DOMContentLoaded', () => {
  const form = document.getElementById('pcadvancedoptician-form');
  if (!form) {
    return;
  }

  const basePrice = parseFloat(form.closest('.pcadvancedoptician').dataset.basePrice || 0);
  const priceEl = document.getElementById('pcadvancedoptician-price');

  const recalcPrice = () => {
    let total = basePrice;
    form.querySelectorAll('input[type="radio"], input[type="checkbox"]').forEach((input) => {
      if (input.checked) {
        total += parseFloat(input.dataset.price || 0);
      }
    });
    priceEl.textContent = total.toFixed(2);
  };

  form.addEventListener('change', recalcPrice);
  recalcPrice();

  form.addEventListener('submit', async (event) => {
    event.preventDefault();

    const formData = new FormData(form);
    const configuration = {
      product_id: parseInt(formData.get('product_id'), 10),
      base_price: basePrice,
      lens_type_id: parseInt(formData.get('lens_type_id'), 10) || null,
      lens_index_id: parseInt(formData.get('lens_index_id'), 10) || null,
      color_id: parseInt(formData.get('color_id'), 10) || null,
      treatment_ids: formData.getAll('treatment_ids[]').map((value) => parseInt(value, 10)),
      graduation: {
        od: {
          sphere: formData.get('graduation[od][sphere]'),
          cylinder: formData.get('graduation[od][cylinder]'),
          axis: formData.get('graduation[od][axis]'),
          addition: formData.get('graduation[od][addition]'),
          pupillary_distance: formData.get('graduation[od][pupillary_distance]'),
        },
        og: {
          sphere: formData.get('graduation[og][sphere]'),
          cylinder: formData.get('graduation[og][cylinder]'),
          axis: formData.get('graduation[og][axis]'),
          addition: formData.get('graduation[og][addition]'),
          pupillary_distance: formData.get('graduation[og][pupillary_distance]'),
        },
      },
    };

    formData.set('configuration', JSON.stringify(configuration));

    try {
      const response = await fetch(form.dataset.action, {
        method: 'POST',
        body: formData,
      });
      const result = await response.json();
      if (result.success && result.cart_url) {
        window.location.href = result.cart_url;
        return;
      }
      alert(result.message || 'Unable to add configuration to cart.');
    } catch (error) {
      alert('Unable to add configuration to cart.');
    }
  });
});
