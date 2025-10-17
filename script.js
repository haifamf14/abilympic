$(function(){
// Menu toggle
$('#menuBtn').click(function(){ $('#mainNav').toggleClass('active'); });


// Swipe slideshow
var slider = document.getElementById('slider');
if (slider) Swipe(slider, {auto:3000, speed:300});


// Modal
$('.viewBtn').click(function(){
$('#modalName').text($(this).data('name'));
$('#modalPrice').text($(this).data('price'));
$('#modalDesc').text($(this).data('desc'));
$('#modal').addClass('show');
});
$('#closeModal').click(function(){ $('#modal').removeClass('show'); });
$('#addCart').click(function(){ alert('Added to cart!'); $('#modal').removeClass('show'); });


// Form validation
$('#contactForm').on('submit', function(){
var ok=true;
$(this).find('[required]').each(function(){ if(!$(this).val()) ok=false; });
if(!ok){ alert('Please fill in all required fields.'); return false; }
});
});