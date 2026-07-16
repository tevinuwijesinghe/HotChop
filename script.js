function changeView() {
    var signup = document.getElementById("signUpBox");
    var signin = document.getElementById("signInBox");

    signup.classList.toggle("d-none");
    signin.classList.toggle("d-none");
}

function signUp() {

    var f = document.getElementById("f");
    var l = document.getElementById("l");
    var e = document.getElementById("e");
    var p = document.getElementById("p");
    var m = document.getElementById("m");
    var g = document.getElementById("g");

    var form = new FormData;
    form.append("f", f.value);
    form.append("l", l.value);
    form.append("e", e.value);
    form.append("p", p.value);
    form.append("m", m.value);
    form.append("g", g.value);

    var request = new XMLHttpRequest();

    request.onreadystatechange = function () {
        if (request.readyState == 4) {
            var text = request.responseText;
            if (text == "success") {
                document.getElementById("msg").innerHTML = text;
                document.getElementById("msg").className = "bi bi-check2-circle fs-5";
                document.getElementById("alertdiv").className = "alert alert-success";
                document.getElementById("msgdiv").className = "d-block";
            } else {
                document.getElementById("msg").innerHTML = text;
                document.getElementById("msgdiv").className = "d-block";
            }
        }
    }

    request.open("POST", "signUpProcess.php", true);
    request.send(form);

}

function signIn() {

    var email = document.getElementById("email2");
    var password = document.getElementById("password2");
    var rememberme = document.getElementById("rememberme");

    var f = new FormData();
    f.append("e", email.value);
    f.append("p", password.value);
    f.append("r", rememberme.checked);

    var r = new XMLHttpRequest();

    r.onreadystatechange = function () {
        if (r.readyState == 4) {
            var t = r.responseText;
            if (t == "success") {
                window.location = "index.php";
            } else {
                document.getElementById("msg2").innerHTML = t;
            }

        }
    };

    r.open("POST", "signInProcess.php", true);
    r.send(f);

}

function signout() {

    var r = new XMLHttpRequest();

    r.onreadystatechange = function () {
        if (r.readyState == 4 && r.status == 200) {
            var t = r.responseText;
            if (t == "success") {

                //window.location = "index.php";
                window.location = "index.php";

            } else {
                alert(t);
            }
        }
    }

    r.open("GET", "signoutProcess.php", true);
    r.send();

}

var bm;
function forgotPassword() {

    var m = document.getElementById("forgotPasswordModal");
    bm = new bootstrap.Modal(m);
    bm.show();

    var email = document.getElementById("email2");

    var r = new XMLHttpRequest();

    r.onreadystatechange = function () {
        if (r.readyState == 4 && r.status == 200) {
            var t = r.responseText;
            alert(t);
        }
    }

    r.open("GET", "forgotPasswordProcess.php?e=" + email.value, true);
    r.send();
}

function showPassword1() {

    var i = document.getElementById("npi");
    var eye = document.getElementById("e1");

    if (i.type == "password") {
        i.type = "text";
        eye.className = "bi bi-eye-fill";
    } else {
        i.type = "password";
        eye.className = "bi bi-eye-slash-fill";
    }

}

function showPassword2() {

    var i = document.getElementById("rnp");
    var eye = document.getElementById("e2");

    if (i.type == "password") {
        i.type = "text";
        eye.className = "bi bi-eye-fill";
    } else {
        i.type = "password";
        eye.className = "bi bi-eye-slash-fill";
    }

}

function showPassword3() {

    var i = document.getElementById("password");
    var eye = document.getElementById("ey");

    if (i.type == "password") {
        i.type = "text";
        eye.className = "bi bi-eye-fill";
    } else {
        i.type = "password";
        eye.className = "bi bi-eye-slash-fill";
    }

}

function resetpw() {

    var email = document.getElementById("email2");
    var np = document.getElementById("npi");
    var rnp = document.getElementById("rnp");
    var vcode = document.getElementById("vc");

    var f = new FormData();
    f.append("e", email.value);
    f.append("n", np.value);
    f.append("r", rnp.value);
    f.append("v", vcode.value);

    var r = new XMLHttpRequest();

    r.onreadystatechange = function () {
        if (r.readyState == 4) {
            var t = r.responseText;
            if (t == "success") {

                bm.hide();
                alert("Password reset success");

            } else {
                alert(t);
            }

        }
    };

    r.open("POST", "resetPassword.php", true);
    r.send(f);

}



$(document).ready(function () {
    $('.filters_menu li').on('click', function () {
        $('.filters_menu li').removeClass('active');
        $(this).addClass('active');

        var category = $(this).attr('data-filter');

        if (category === '*') {
            $('.food_item').fadeIn();
        } else {
            $('.food_item').hide();
            $(category).fadeIn();
        }
    });
});

// add item to cart
function addItemToCart(item) {
  
    $('.cart-items').append('<li class="cart-item">' + item.name + ' - $' + item.price + '</li>');
    

    var total = parseFloat($('.total-amount').text());
    total += parseFloat(item.price);
    $('.total-amount').text(total.toFixed(2));
    
  
    var itemCount = $('.cart-items li').length;
    $('.cart-count').text(itemCount);
  }
  
  
  $('.cart-icon').click(function() {
    $('.cart-content').toggleClass('open');
  });
  
  var item = { name: 'Product Name', price: '10.99' };
  addItemToCart(item);
  

function addReview(){

    e = document.getElementById("remail");
    r = document.getElementById("review");

    var f = new FormData();
    f.append("re", e.value);
    f.append("rr", r.value);

    var r = new XMLHttpRequest();

    r.onreadystatechange = function () {
        if (r.readyState == 4) {
            var t = r.responseText;
            if (t == "success") {

                
                alert("Thankyou !, Your Review sent successfull.");

            } else {
                alert(t);
            }

        }
    };

    r.open("POST", "addReviewProcess.php", true);
    r.send(f);

}

function updateProfile(){

   var profile_image = document.getElementById("profileimg");
   var first_name = document.getElementById("fname");
   var last_name = document.getElementById("lname");
   var mobile_no = document.getElementById("mobile");
   var password = document.getElementById("password");
   var email_address = document.getElementById("email");
   var address_line1 = document.getElementById("line1");
   var address_line2 = document.getElementById("line2");
   var province = document.getElementById("province");
   var district = document.getElementById("district");
   var city = document.getElementById("city");
   var postal_code = document.getElementById("pc");

    var f = new FormData();
    f.append("img",profile_image.files[0]);
    f.append("fn",first_name.value);
    f.append("ln",last_name.value);
    f.append("mn",mobile_no.value);
    f.append("pw",password.value);
    f.append("ea",email_address.value);
    f.append("al1",address_line1.value);
    f.append("al2",address_line2.value);
    f.append("p",province.value);
    f.append("d",district.value);
    f.append("c",city.value);
    f.append("pc",postal_code.value);

    var r = new XMLHttpRequest();

    r.onreadystatechange = function (){
        if(r.status == 200 && r.readyState == 4){
            var t = r.responseText;

            if (t == "success") {
                signout();
                window.location = "index.php"; 
                 
            }else{
                 alert(t);
            }
           
        }
    }

    r.open("POST","userProfileUpdateProcess1.php",true);
    r.send(f);
}

function basicSearch(x){
    var text = document.getElementById("kw").value;
    var select = document.getElementById("c").value;

    var f = new FormData();
    f.append("t", text);
    f.append("s", select);
    f.append("page", x);

    var r = new XMLHttpRequest();

    r.onreadystatechange = function(){
        if (r.status == 200 && r.readyState == 4){
            var t = r.responseText;
            document.getElementById("basicSearchResult").innerHTML = t;
        }
    }

    r.open("POST", "basicSearchProcess.php", true);
    r.send(f);
}
function checkValue(qty) {
    var input = document.getElementById("qty_input");

    if (input.value <= 0) {
        alert("Quantity must be 1 or more");
        input.value = 1;
    } else if (input.value > qty) {
        alert("Maximum quantity achieved");
        input.value = qty;
    }
}

function qty_inc(qty) {
    var input = document.getElementById("qty_input");
    if (input.value < qty) {
        var newValue = parseInt(input.value) + 1;
        input.value = newValue.toString();
    } else {
        alert("Maximum quantity has achieved");
        input.value = qty;
    }
}

function qty_dec() {
    var input = document.getElementById("qty_input");
    if (input.value > 1) {
        var newValue = parseInt(input.value) - 1;
        input.value = newValue.toString();
    } else {
        alert("Minimum quantity has achieved");
        input.value = 1;
    }
}

function changeQty(id) {
    // alert(id);
    var qty = document.getElementById("qty_num").value;
    var request = new XMLHttpRequest();
    request.onreadystatechange = function () {
        if (request.status == 200 && request.readyState == 4) {
            var response = request.responseText;
            if (response == "Updated") {
                window.location.reload();
            } else {
                alert(response);
            }
        }
    };

    request.open(
        "GET",
        "cartQytUpdateProcess.php?qty=" + qty + "&id=" + id,
        true
    );
    request.send();
}


function addToCart(id) {

    var r = new XMLHttpRequest();

    r.onreadystatechange = function () {
        if (r.readyState == 4) {
            var t = r.responseText;
            alert(t);
        }
    }

    r.open("GET", "addToCartProcess.php?id=" + id, true);
    r.send();

}
function paynow(pid) {
    var qty = document.getElementById("qty_input").value;
    
    var request = new XMLHttpRequest();
    request.onreadystatechange = function () {
        if (request.status == 200 && request.readyState == 4) {
            var response = request.responseText;
            //alert(response);

            var obj = JSON.parse(response);
            var mail = obj["umail"];
            var amount = obj["amount"];
            // alert(mail)
            // alert(amount)
            if (response == 1) {
                alert("Please Login");
            } else if (response == 2) {
                alert("Please update your profile");
                window.location = "userProfile.php";
            } else {
                // Payment completed. It can be a successful failure.
                payhere.onCompleted = function onCompleted(orderId) {
                    console.log("Payment completed. OrderID:" + orderId);
                    alert("Payment Completed. OrderID: " + orderId);
                    saveInvoice(orderId, pid, mail, amount, qty);
                };

                // Payment window closed
                payhere.onDismissed = function onDismissed() {
                    // Note: Prompt user to pay again or show an error page
                    console.log("Payment dismissed");
                };

                // Error occurred
                payhere.onError = function onError(error) {
                    // Note: show an error page
                    console.log("Error:" + error);
                };

                // Put the payment variables here
                var payment = {
                    sandbox: true,
                    merchant_id: obj["mid"], // Replace your Merchant ID
                    return_url: "http://localhost/eshop/singleProductView.php?id=" + pid, // Important
                    cancel_url: "http://localhost/eshop/singleProductView.php?id=" + pid, // Important
                    notify_url: "http://sample.com/notify",
                    order_id: obj["id"],
                    items: obj["item"],
                    amount: obj["amount"],
                    currency: "LKR",
                    hash: obj["hash"], // *Replace with generated hash retrieved from backend
                    first_name: obj["fname"],
                    last_name: obj["lname"],
                    email: obj["umail"],
                    phone: obj["mobile"],
                    address: obj["address"],
                    city: obj["city"],
                    country: "Sri Lanka",
                    delivery_address: obj["address"],
                    delivery_city: obj["city"],
                    delivery_country: "Sri Lanka",
                    custom_1: "",
                    custom_2: "",
                };

                // Show the payhere.js popup, when "PayHere Pay" is clicked
                // document.getElementById('payhere-payment').onclick = function (e) {
                payhere.startPayment(payment);
                // };
            }
        }
    }
    request.open("GET", "payNowProcess.php?id=" + pid + "&qty=" + qty, true);
    request.send();
}

// Add Product :-

function changeProductImage() {
    var image = document.getElementById("imageuploader");

    image.onchange = function () {
        var file_count = image.files.length;

        if (file_count <= 3) {
            for (var x = 0; x < file_count; x++) {
                var file = this.files[x];
                var url = window.URL.createObjectURL(file);

                document.getElementById("i" + x).src = url;

            }
        } else {
            alert("Please Select 3 or Less than 3 images");
        }
    }

}

// Add Product :-

function changeProductImage() {
    var image = document.getElementById("imageuploader");

    image.onchange = function () {
        var file_count = image.files.length;

        if (file_count <= 3) {
            for (var x = 0; x < file_count; x++) {
                var file = this.files[x];
                var url = window.URL.createObjectURL(file);

                document.getElementById("i" + x).src = url;

            }
        } else {
            alert("Please Select 3 or Less than 3 images");
        }
    }

}


function addProduct() {
    var category = document.getElementById("category");

    var title = document.getElementById("title");

    // var condition = 0;
    // if (document.getElementById("b").checked) {
    //     condition = 1

    // } else if (document.getElementById("u").checked) {
    //     condition = 2;
    // }

    // var color = document.getElementById("clr");
    var qty = document.getElementById("qty");
    var cost = document.getElementById("cost");
    var dwc = document.getElementById("dwc");
    var desc = document.getElementById("desc");
    var image = document.getElementById("imageuploader");

    var f = new FormData();

    f.append("ca", category.value);
    f.append("t", title.value);
    // f.append("con", condition);
    // f.append("col", color.value);
    f.append("qty", qty.value);
    f.append("cost", cost.value);
    f.append("dwc", dwc.value);
    f.append("desc", desc.value);
    // f.append("image",image[0]);

    var file_count = image.files.length;

    for (var x = 0; x < file_count; x++) {
        f.append("image" + x, image.files[x]);
    }


    var r = new XMLHttpRequest();

    r.onreadystatechange = function () {
        if (r.readyState == 4) {
            var t = r.responseText;
            if (t == "Product Image Saved Successfully") {
                window.location.reload();
            } else {
                alert(t);
            }
        }
    }

    r.open("POST", "adminAddProductProcess.php", true);
    r.send(f);

}

function verify() {

    var Verification = document.getElementById("vcode");

    var r = new XMLHttpRequest();

    r.onreadystatechange = function () {
        if (r.readyState == 4) {
            var t = r.responseText;
            if (t == "Success") {
                av.hide();
                window.location = "adminPanel.php";
            } else {
                alert(t);
            }
        }
    }

    r.open("GET", "verificationProcess.php?v=" + Verification.value, true);
    r.send();

}

var av;
function adminVerification() {
    // alert("ok");
    var email = document.getElementById("e");

    var f = new FormData();
    f.append("e", email.value);

    var r = new XMLHttpRequest();

    r.onreadystatechange = function () {
        if (r.readyState == 4) {
            var t = r.responseText;
            if (t == "Success") {
                var adminVerificationModal = document.getElementById("verificationModal");
                av = new bootstrap.Modal(adminVerificationModal);
                av.show();
            } else {
                alert(t);
            }
        }
    }

    r.open("POST", "adminVerificationProcess.php", true);
    r.send(f);
}

function back() {
    alert("ok");
}
function blockUser(email) {

    var request = new XMLHttpRequest();

    request.onreadystatechange = function () {
        if (request.readyState == 4) {
            var txt = request.responseText;
            if (txt == "blocked") {
                document.getElementById("ub" + email).innerHTML = "Unblock";
                document.getElementById("ub" + email).classList = "btn btn-success";
            } else if (txt == "unblocked") {
                document.getElementById("ub" + email).innerHTML = "Block";
                document.getElementById("ub" + email).classList = "btn btn-danger";
            } else {
                alert(txt);
            }
        }
    }

    request.open("GET", "userBlockProcess.php?email=" + email, true);
    request.send();

}

function deleteFromCart(id) {

    var r = new XMLHttpRequest();

    r.onreadystatechange = function () {
        if (r.readyState == 4) {
            var t = r.responseText;
            if (t == "success") {
                alert("Product removed from cart");
                window.location.reload();
            } else {
                alert(t);
            }
        }
    }

    r.open("GET", "deleteFromCartProcess.php?id=" + id, true);
    r.send();

}
function addProduct() {
    var category = document.getElementById("category");
    var title = document.getElementById("title");


    var qty = document.getElementById("qty");
    var cost = document.getElementById("cost");
    var dwc = document.getElementById("dwc");
    var desc = document.getElementById("desc");
    var image = document.getElementById("imageuploader");

    var f = new FormData();

    f.append("ca", category.value);

    f.append("t", title.value);

    f.append("qty", qty.value);
    f.append("cost", cost.value);
    f.append("dwc", dwc.value);
    f.append("desc", desc.value);

    var file_count = image.files.length;

    for (var x = 0; x < file_count; x++) {

        f.append("image" + x, image.files[x]);

    }

    var r = new XMLHttpRequest();

    r.onreadystatechange = function () {
        if (r.readyState == 4) {
            var t = r.responseText;

            if (t == "Product images saved successfully") {
                window.location.reload();
            } else {
                alert(t);
            }

        }
    }

    r.open("POST", "adminAddProductProcess.php", true);
    r.send(f);

}
function printReport() {
    var body = document.body.innerHTML;
    var page = document.getElementById("page").innerHTML;
    document.body.innerHTML = page;
    window.print();
    document.body.innerHTML = body;
}

function saveInvoice(orderId, id, mail, amount, qty) {
    var f = new FormData();
    f.append("o", orderId);
    f.append("i", id);
    f.append("m", mail);
    f.append("a", amount);
    f.append("q", qty);

    var r = new XMLHttpRequest();

    r.onreadystatechange = function () {
        if (r.readyState == 4) {
            var t = r.responseText;
            if (t == "1") {
                window.location = "invoice.php?id=" + orderId;
            } else {
                alert(t);
            }
        }
    };

    r.open("POST", "saveInvoice.php", true);
    r.send(f);
}