$(document).ready(function() {
    // Обработка добавления в корзину
    $('.add-to-cart-form').on('submit', function(e) {
        e.preventDefault();
        
        const form = $(this);
        const productId = form.find('input[name="productId"]').val();
        
        $.ajax({
            url: '/cart/add',
            method: 'POST',
            data: {productId: productId},
            success: function(response) {
                if (response.success) {
                    // Обновляем счетчик корзины в навигации
                    $('.navbar-nav .nav-link[href="/cart/index"]')
                        .text('Корзина (' + response.cartCount + ')');
                    
                    // Показываем уведомление
                    showAlert(response.message, 'success');
                } else {
                    showAlert(response.message, 'danger');
                }
            },
            error: function() {
                showAlert('Ошибка при добавлении в корзину', 'danger');
            }
        });
    });
});