jQuery(document).ready(function ($) {
  $(".update-cart-quantity").on("click", function (e) {
    e.preventDefault();
    var product_id = $(this).data("product-id");
    var quantity = $(this).siblings(".cart-quantity").val();

    $.ajax({
      url: ajax_object.ajax_url,
      type: "post",
      data: {
        action: "update_cart_quantity",
        product_id: product_id,
        quantity: quantity,
      },
      success: function (response) {
        // Handle success response (e.g., update UI)
        // alert("Cart quantity updated successfully.");
        // Optionally, you can reload the cart page or update the cart summary
        // Delay the page reload by 2 seconds
        setTimeout(function () {
          location.reload(); // Reload the page
        }, 500); // 2000 milliseconds = 2 seconds
      },
      error: function (xhr, status, error) {
        // Handle error response
        console.error(error);
      },
    });
  });
});
