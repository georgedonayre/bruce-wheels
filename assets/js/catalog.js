// narrows down the model and variant dropdowns based on the selected make/model, then submits the form automatically whenever the sort dropdown changes.
document.addEventListener("DOMContentLoaded", function () {
  var makeSelect = document.getElementById("filter-make");
  var modelSelect = document.getElementById("filter-model");
  var variantSelect = document.getElementById("filter-variant");
  var sortSelect = document.getElementById("sort");
  var form = document.getElementById("filter-form");

  if (!makeSelect || !modelSelect || !variantSelect) {
    return;
  }

  // hides and disables options whose data-make or data-model does not match parentValue
  function filterOptions(select, attrName, parentValue) {
    for (var i = 0; i < select.options.length; i++) {
      var option = select.options[i];
      if (!option.value) {
        continue; // always keep the "Any ..." option
      }

      var matches =
        !parentValue || option.getAttribute("data-" + attrName) === parentValue;
      option.hidden = !matches;
      option.disabled = !matches;
    }

    // reset to Any if the currently selected option became hidden.
    var chosen = select.options[select.selectedIndex];
    if (chosen && chosen.disabled) {
      select.value = "";
    }
  }

  function updateDropdowns() {
    filterOptions(modelSelect, "make", makeSelect.value);

    if (modelSelect.value) {
      filterOptions(variantSelect, "model", modelSelect.value);
    } else {
      filterOptions(variantSelect, "make", makeSelect.value);
    }
  }

  makeSelect.addEventListener("change", updateDropdowns);
  modelSelect.addEventListener("change", updateDropdowns);
  updateDropdowns();

  if (sortSelect && form) {
    sortSelect.addEventListener("change", function () {
      form.submit();
    });
  }
});
