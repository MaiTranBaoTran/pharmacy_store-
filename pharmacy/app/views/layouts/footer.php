<script>

let index = 0;

let slides = document.querySelectorAll(".slide");

function showSlide(i){

slides.forEach(s => s.classList.remove("active"));

slides[i].classList.add("active");

}

document.querySelector(".next").onclick = function(){

index++;

if(index >= slides.length) index = 0;

showSlide(index);

}

document.querySelector(".prev").onclick = function(){

index--;

if(index < 0) index = slides.length - 1;

showSlide(index);

}

setInterval(function(){

index++;

if(index >= slides.length) index = 0;

showSlide(index);

},4000);

</script>

</body>
</html>