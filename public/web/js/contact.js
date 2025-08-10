

$('.add_message').submit(function(e){

    e.preventDefault();

    let name = $('._name').val();
    let email = $('._email').val();
    let phone = $('._phone').val();
    let message = $('._message').val();


    if(! name){
        $('._name').attr('placeholder' , 'enter your name');
    }

    if(! email){
        $('._email').attr('placeholder' , 'enter your email');
    }

    if(! phone){
        $('._phone').attr('placeholder' , 'enter your phone');
    }

    if(! message){
        $('._message').attr('placeholder' , 'enter your message');
    }



    if( name && email && phone && message ){
        
        $.ajax({

            method : "POST",
            url : "save_message",
            data : {
                name: name,
                email: email,
                phone: phone,
                message: message,
                _token: _token,
            },
            success : function(call_ms){  

                $('._call').html(call_ms);
                
                setTimeout(() => {
                    $('._name').val('');
                    $('._email').val('');
                    $('._phone').val('');
                    $('._message').val('');

                    $('._call').html('');
                }, 2000);

            },
            error : function(error){
                console.log(error);
                
            },

        });

    }


});