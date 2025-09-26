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

function showAlert(message, type) {
    const alertHtml = `
        <div class="alert alert-${type} alert-dismissible fade show" role="alert">
            ${message}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    `;
    
    // Добавляем alert в начало контейнера
    $('.container').prepend(alertHtml);
    
    // Автоматически скрываем через 3 секунды
    setTimeout(() => {
        $('.alert').alert('close');
    }, 3000);
}