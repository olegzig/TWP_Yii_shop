$(document).ready(function () {
  // Обработка добавления в корзину
  $(document).on("submit", ".add-to-cart-form", function (e) {
    e.preventDefault();

    const form = $(this)[0];
    const formData = new FormData(form);
    const button = $(this).find('button[type="submit"]');
    const originalText = button.html();

    // Показываем индикатор загрузки
    button
      .html('<i class="bi bi-hourglass"></i> Добавляем...')
      .prop("disabled", true);

    $.ajax({
      url: form.action,
      method: "POST",
      data: formData,
      processData: false,
      contentType: false,
      success: function (response) {
        if (response.success) {
          // Обновляем счетчик корзины
          updateCartCount(response.cartCount);
          showAlert(response.message, "success");

          // Возвращаем кнопку в исходное состояние через секунду
          setTimeout(() => {
            button.html(originalText).prop("disabled", false);
          }, 1000);
        } else {
          showAlert(response.message, "danger");
          button.html(originalText).prop("disabled", false);
        }
      },
      error: function (xhr, status, error) {
        showAlert("Ошибка при добавлении в корзину", "danger");
        button.html(originalText).prop("disabled", false);
      },
    });
  });

  // Функция обновления счетчика корзины
  function updateCartCount(count) {
    $('.navbar-nav .nav-link[href*="cart"]').html(
      '<i class="bi bi-cart"></i> Корзина (' + count + ")"
    );
  }
});

function showAlert(message, type) {
  // Удаляем существующие алерты
  $(".alert-dismissible").alert("close");

  const alertHtml = `
        <div class="alert alert-${type} alert-dismissible fade show" role="alert" 
             style="position: fixed; top: 80px; right: 20px; z-index: 1000; min-width: 300px;">
            <i class="bi bi-${
              type === "success" ? "check-circle" : "exclamation-triangle"
            }"></i>
            ${message}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    `;

  $("body").append(alertHtml);

  setTimeout(() => {
    $(".alert-dismissible").alert("close");
  }, 3000);
}
