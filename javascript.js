$(function(){
  // Hamburger toggle
  function toggleNav() {
    $('.main-nav').toggle();
  }
  $('#hamburger, #hamburger2, #hamburger3').on('click', toggleNav);

  // Initialize Swipe carousel on #slider
  var slider = document.getElementById('slider');
  if (slider && window.Swipe) {
    var s = Swipe(slider, {startSlide:0, speed:400, auto:4000});
    $('#prev').on('click',function(){s.prev();});
    $('#next').on('click',function(){s.next();});
  }

  // Product modal logic
  $('.view-details').on('click', function(){
    var p = $(this).data('product');
    if (typeof p === 'string') p = JSON.parse(p);
    $('#modalTitle').text(p.title);
    $('#modalDesc').text(p.desc);
    $('#modalPrice').text(p.price);
    $('#modalGallery').empty();
    (p.images||[]).forEach(function(src){
      $('#modalGallery').append($('<img>').attr('src',src));
    });
    $('#addToCart').data('product',p);
    $('#productModal').addClass('open').attr('aria-hidden','false');
  });
  $('.modal-close').on('click',function(){ $('#productModal').removeClass('open').attr('aria-hidden','true'); });

  // Add to cart simulation
  $('#addToCart').on('click', function(){
    var p = $(this).data('product');
    // simulate cart in sessionStorage
    var cart = JSON.parse(sessionStorage.getItem('ktk_cart')||'[]');
    cart.push({id:p.id,title:p.title,price:p.price});
    sessionStorage.setItem('ktk_cart', JSON.stringify(cart));
    alert(p.title + ' added to cart (simulation). Total items: ' + cart.length);
    $('#productModal').removeClass('open').attr('aria-hidden','true');
  });

  // Contact form client-side validation
  $('#contactForm').on('submit', function(e){
    var valid = true;
    var email = $(this).find('[name=email]').val().trim();
    var name = $(this).find('[name=fullname]').val().trim();
    var msg = $(this).find('[name=message]').val().trim();
    if (!name) valid = false;
    if (!msg) valid = false;
    var emailRe = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    if (!emailRe.test(email)) valid = false;
    if (!valid){ e.preventDefault(); alert('Please fill required fields correctly.'); }
  });
});$(function(){
  // Hamburger toggle
  function toggleNav() {
    $('.main-nav').toggle();
  }
  $('#hamburger, #hamburger2, #hamburger3').on('click', toggleNav);

  // Initialize Swipe carousel on #slider
  var slider = document.getElementById('slider');
  if (slider && window.Swipe) {
    var s = Swipe(slider, {startSlide:0, speed:400, auto:4000});
    $('#prev').on('click',function(){s.prev();});
    $('#next').on('click',function(){s.next();});
  }

  // Product modal logic
  $('.view-details').on('click', function(){
    var p = $(this).data('product');
    if (typeof p === 'string') p = JSON.parse(p);
    $('#modalTitle').text(p.title);
    $('#modalDesc').text(p.desc);
    $('#modalPrice').text(p.price);
    $('#modalGallery').empty();
    (p.images||[]).forEach(function(src){
      $('#modalGallery').append($('<img>').attr('src',src));
    });
    $('#addToCart').data('product',p);
    $('#productModal').addClass('open').attr('aria-hidden','false');
  });
  $('.modal-close').on('click',function(){ $('#productModal').removeClass('open').attr('aria-hidden','true'); });

  // Add to cart simulation
  $('#addToCart').on('click', function(){
    var p = $(this).data('product');
    // simulate cart in sessionStorage
    var cart = JSON.parse(sessionStorage.getItem('ktk_cart')||'[]');
    cart.push({id:p.id,title:p.title,price:p.price});
    sessionStorage.setItem('ktk_cart', JSON.stringify(cart));
    alert(p.title + ' added to cart (simulation). Total items: ' + cart.length);
    $('#productModal').removeClass('open').attr('aria-hidden','true');
  });

  // Contact form client-side validation
  $('#contactForm').on('submit', function(e){
    var valid = true;
    var email = $(this).find('[name=email]').val().trim();
    var name = $(this).find('[name=fullname]').val().trim();
    var msg = $(this).find('[name=message]').val().trim();
    if (!name) valid = false;
    if (!msg) valid = false;
    var emailRe = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    if (!emailRe.test(email)) valid = false;
    if (!valid){ e.preventDefault(); alert('Please fill required fields correctly.'); }
  });
});