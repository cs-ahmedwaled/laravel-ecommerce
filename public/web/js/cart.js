


$('.addToCart').click(function(){

    let product_id = $(this).attr('product_id');
    // console.log(product_id);


    $.ajax({

        method : "POST",
        url : "cart",
        data : {
            product_id : product_id ,
            _token : _token ,
        },
        success : function(data){

            $(".cart-items").load(location.href + " .cart-items");
        },
        error : function(error){
            console.log(error);
        },
    });

})