
AOS.init({once:true});

$(window).scroll(function() {    
    var scroll = $(window).scrollTop();
    if (scroll >= 300) {
        $("header").addClass("darkHeader");
    }
    else{
        $("header").removeClass("darkHeader");
        // $(".btns_wrap").removeClass("btns_wrap_hover");
    }
});


// gsap animation start
gsap.registerPlugin(ScrollTrigger, ScrollSmoother);


ScrollTrigger.normalizeScroll(true)

// create the smooth scroller FIRST!
let smoother = ScrollSmoother.create({
    smooth: 2,
    effects: true,
    normalizeScroll: true
});

if (document.querySelector(".xlHeader--right")) {
  gsap.to('.xlHeader--right .xlHeader__header', {
    xPercent: -20,
    ease: "none",
    scrollTrigger: {
      trigger: ".xlHeader--right .xlHeader__header",
      start: "top center",
      end: "bottom top",
      scrub: true
    }
  });
}

if (document.querySelector(".xlHeader--right1")) {
  gsap.to('.xlHeader--right1 .xlHeader__header1', {
    xPercent: -20,
    ease: "none",
    scrollTrigger: {
      trigger: ".xlHeader--right1 .xlHeader__header1",
      start: "top center",
      end: "bottom top",
      scrub: true
    }
  });
}
if (document.querySelector(".xlHeader--right2")) {
  gsap.to('.xlHeader--right2 .xlHeader__header2', {
    xPercent: -20,
    ease: "none",
    scrollTrigger: {
      trigger: ".xlHeader--right2 .xlHeader__header2",
      start: "top center",
      end: "bottom top",
      scrub: true
    }
  });
}

if (document.querySelector(".xlHeader--left")) {
  gsap.to('.xlHeader--left .xlHeader__header', {
    xPercent: 50,
    ease: "none",
    scrollTrigger: {
      trigger: ".xlHeader--left .xlHeader__header",
      start: "top center",
      end: "bottom top",
      scrub: true,
    }
  });
}

if (document.querySelector(".xlHeader--left1")) {
  gsap.to('.xlHeader--left1 .xlHeader__header1', {
    xPercent: 20,
    ease: "none",
    scrollTrigger: {
      trigger: ".xlHeader--left1 .xlHeader__header1",
      start: "top center",
      end: "bottom top",
      scrub: true,
    }
  });
}




let num = document.querySelectorAll(".counterup");
let numArray = Array.from(num)

numArray.map((item)=>{
    let count = 0
    function counterup(){
        count++
        item.innerHTML = count

        if(count == item.dataset.number){
            clearInterval(stop)
        }
    }

    let stop = setInterval(function(){
        counterup()
    },100)
})





$('#ModrenSlider').owlCarousel({
    loop:true,
    nav:false,
    dosts:false,
    margin:10,
    autoplay:true,
    speed:2000,
    responsive:{
        0:{
            items:1
        },
        600:{
            items:3
        },            
        960:{
            items:5
        },
        1200:{
            items:3
        }
    }
});






$('#ChildrenSlider').owlCarousel({
    loop:true,
   nav:false,
    dosts:false,
    margin:10,
    autoplay:true,
    speed:2000,
    responsive:{
        0:{
            items:1
        },
        600:{
            items:3
        },            
        960:{
            items:5
        },
        1200:{
            items:3
        }
    }
});

$('#BookSlider').owlCarousel({
    loop:true,
    nav:false,
    dots:false,
    margin:10,
    autoplay:true,
    speed:2000,
    responsive:{
        0:{
            items:1
        },
        600:{
            items:3
        },            
        960:{
            items:5
        },
        1200:{
            items:3
        }
    }
});








