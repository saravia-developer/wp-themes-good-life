class PageArticles {
  constructor() {
    this.markCheckboxesFromQuery();
    this.categoriesFilterWithCheckbox();
  }

  // Marcar checkboxes después de recargar según el query param
  markCheckboxesFromQuery() {
    const url = new URL(window.location.href);
    const params = url.searchParams;

    // Un solo param separado por "+"
    const paramValue = params.get("gl_type_category") || "";
    const selectedCategories = paramValue.split("+").filter(Boolean);

    const checkboxes = document.querySelectorAll(
      "#filterForm .categories-filter .category-filter input"
    );

    [...checkboxes].forEach((checkbox) => {
      if (selectedCategories.includes(checkbox.value)) {
        checkbox.checked = true;
      }
    });
  }

  categoriesFilterWithCheckbox() {
    const checkboxes = document.querySelectorAll(
      "#filterForm .categories-filter .category-filter input"
    );

    [...checkboxes].forEach((checkbox) => {
      checkbox.addEventListener("change", this.checkboxFilter.bind(this));
    });
  }

  checkboxFilter(e) {
    const url = new URL(window.location.href);
    const params = url.searchParams;

    const checkbox = e.target;
    const value = checkbox.value;

    // Convertir param → array
    let selected = (params.get("gl_type_category") || "")
      .split("+")
      .filter(Boolean);

    if (checkbox.checked) {
      // agregar categoría si no existe
      if (!selected.includes(value)) selected.push(value);
    } else {
      // quitar categoría
      selected = selected.filter((c) => c !== value);
    }

    // unir de nuevo con "+"
    const finalValue = selected.join("+");

    if (finalValue) {
      params.set("gl_type_category", finalValue);
    } else {
      params.delete("gl_type_category");
    }

    // Actualizar URL
    window.history.pushState({}, "", url);

    // Recargar
    this.reloadPage();
  }

  reloadPage() {
    window.location.reload();
  }
}

window.addEventListener("DOMContentLoaded", () => new PageArticles());

