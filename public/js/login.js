/*
==========================================================
    SISTEMA PMC
    VERONICA MESTIZA GÓMEZ
==========================================================
*/


document.addEventListener("DOMContentLoaded", function(){


const campoCCT = document.querySelector(
    'input[name="usuario"]'
);


if(campoCCT){


    campoCCT.addEventListener(
        "input",
        function(){

            this.value =
            this.value.toUpperCase();

        }

    );


}



const botonesPassword =
document.querySelectorAll(
".mostrar-password"
);



botonesPassword.forEach(function(boton){


    boton.addEventListener(
        "click",
        function(){


            let input =
            this.parentElement.querySelector(
                "input"
            );


            if(input.type==="password"){


                input.type="text";


                this.innerHTML =
                '<i class="bi bi-eye-slash"></i>';


            }else{


                input.type="password";


                this.innerHTML =
                '<i class="bi bi-eye"></i>';


            }


        }
    );


});




function validarCCT(cct){



    let patron =
    /^[0-9]{2}[A-Z]{3}[0-9]{4}[A-Z]{1}$/;


    return patron.test(cct);


}




const formularioEscuela =
document.querySelector(
"#formEscuela"
);



if(formularioEscuela){



formularioEscuela.addEventListener(
"submit",
function(e){



let cct =
campoCCT.value.trim();



if(!validarCCT(cct)){


    e.preventDefault();


    mostrarMensaje(

        "El CCT no tiene un formato válido",

        "danger"

    );


}



});


}



function mostrarMensaje(texto,tipo){



let contenedor =
document.getElementById(
"mensajeSistema"
);



if(!contenedor)
return;



contenedor.innerHTML = `

<div class="alert alert-${tipo}
alert-dismissible fade show">

${texto}

<button
type="button"
class="btn-close"
data-bs-dismiss="alert">

</button>

</div>

`;



}


const botones =
document.querySelectorAll(
"button[type='submit']"
);



botones.forEach(function(btn){



btn.addEventListener(
"click",
function(){


    setTimeout(()=>{


        btn.disabled=true;


    },100);



});


});



});

function mostrarLogin(event,tipo){


    let formularios =
    document.querySelectorAll(".login-form");


    formularios.forEach(function(form){

        form.classList.add("oculto");

    });



    document
    .getElementById(tipo)
    .classList.remove("oculto");



    let botones =
    document.querySelectorAll(".tab");


    botones.forEach(function(btn){

        btn.classList.remove("active");

    });



    event.currentTarget.classList.add("active");

document.addEventListener("DOMContentLoaded", function () {


    const botonesPassword =
        document.querySelectorAll(".mostrar-password");


    botonesPassword.forEach(function (boton) {

        boton.addEventListener("click", function () {

            const input =
                boton.parentElement.querySelector("input");

            const icono =
                boton.querySelector("i");


            if (!input) {
                return;
            }


            if (input.type === "password") {

                input.type = "text";

                if (icono) {
                    icono.classList.remove("bi-eye");
                    icono.classList.add("bi-eye-slash");
                }

            } else {

                input.type = "password";

                if (icono) {
                    icono.classList.remove("bi-eye-slash");
                    icono.classList.add("bi-eye");
                }

            }

        });

    });

});



function mostrarLogin(event, tipo) {

    if (event) {
        event.preventDefault();
    }


    const escuela =
        document.getElementById("escuela");

    const revisor =
        document.getElementById("revisor");


    const tabs =
        document.querySelectorAll(".login-tabs .tab");


    if (!escuela || !revisor) {
        return;
    }


    if (tipo === "escuela") {

        escuela.classList.remove("oculto");

        revisor.classList.add("oculto");

        if (tabs[0]) {
            tabs[0].classList.add("active");
        }

        if (tabs[1]) {
            tabs[1].classList.remove("active");
        }

    }


    if (tipo === "revisor") {

        revisor.classList.remove("oculto");

        escuela.classList.add("oculto");

        if (tabs[1]) {
            tabs[1].classList.add("active");
        }

        if (tabs[0]) {
            tabs[0].classList.remove("active");
        }

    }

}
}