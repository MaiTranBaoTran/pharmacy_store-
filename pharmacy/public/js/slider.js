document.addEventListener("DOMContentLoaded", function () {

let index = 0;

const slides = document.querySelectorAll(".slide");
const nextBtn = document.querySelector(".next");
const prevBtn = document.querySelector(".prev");

if(slides.length === 0) return;

function showSlide(i){

slides.forEach(s => s.classList.remove("active"));

slides[i].classList.add("active");

}

nextBtn.onclick = function(){

index++;

if(index >= slides.length) index = 0;

showSlide(index);

}

prevBtn.onclick = function(){

index--;

if(index < 0) index = slides.length - 1;

showSlide(index);

}

setInterval(function(){

index++;

if(index >= slides.length) index = 0;

showSlide(index);

},4000);

});