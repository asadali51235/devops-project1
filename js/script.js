$(function () {

    // ---- Add to cart (product grid + product detail page) ----
    $(document).on('click', '.add-to-cart-btn', function () {
        const $btn = $(this);
        const productId = $btn.data('id');
        const qty = $btn.closest('.product-detail-actions, .product-card').find('.qty-input').val() || 1;

        $btn.prop('disabled', true).text('Adding...');

        $.post('cart_action.php', { action: 'add', product_id: productId, quantity: qty }, function (res) {
            if (res.success) {
                $('.cart-count').text(res.cart_count);
                $btn.text('Added ✓');
                setTimeout(() => $btn.prop('disabled', false).text('Add to Cart'), 1200);
            } else {
                alert(res.message || 'Could not add product to cart.');
                $btn.prop('disabled', false).text('Add to Cart');
            }
        }, 'json');
    });

    // ---- Quantity +/- on product detail page ----
    $(document).on('click', '.qty-plus', function () {
        const $input = $(this).siblings('.qty-input');
        $input.val(parseInt($input.val() || 1) + 1);
    });
    $(document).on('click', '.qty-minus', function () {
        const $input = $(this).siblings('.qty-input');
        const current = parseInt($input.val() || 1);
        if (current > 1) $input.val(current - 1);
    });

    // ---- Cart page: update quantity ----
    $(document).on('change', '.cart-qty-input', function () {
        const $row = $(this).closest('tr');
        const cartId = $row.data('cart-id');
        const qty = $(this).val();

        $.post('cart_action.php', { action: 'update', cart_id: cartId, quantity: qty }, function (res) {
            if (res.success) {
                $row.find('.line-total').text(res.line_total_formatted);
                $('#cart-subtotal').text(res.subtotal_formatted);
                $('#cart-total').text(res.subtotal_formatted);
                $('.cart-count').text(res.cart_count);
            } else {
                alert(res.message || 'Could not update quantity.');
            }
        }, 'json');
    });

    // ---- Cart page: remove item ----
    $(document).on('click', '.remove-link', function (e) {
        e.preventDefault();
        if (!confirm('Remove this item from your cart?')) return;

        const $row = $(this).closest('tr');
        const cartId = $row.data('cart-id');

        $.post('cart_action.php', { action: 'remove', cart_id: cartId }, function (res) {
            if (res.success) {
                $row.fadeOut(200, function () { $(this).remove(); });
                $('#cart-subtotal').text(res.subtotal_formatted);
                $('#cart-total').text(res.subtotal_formatted);
                $('.cart-count').text(res.cart_count);
                if (res.cart_count === 0) {
                    setTimeout(() => location.reload(), 250);
                }
            }
        }, 'json');
    });

    // ---- Simple client-side validation feedback for checkout/auth forms ----
    $('form.needs-validation').on('submit', function () {
        let valid = true;
        $(this).find('[required]').each(function () {
            if (!$(this).val()) {
                valid = false;
                $(this).css('border-color', '#E8604C');
            } else {
                $(this).css('border-color', '');
            }
        });
        return valid;
    });
});
