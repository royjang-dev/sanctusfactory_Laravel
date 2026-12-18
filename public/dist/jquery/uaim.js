$(function(){
	// aos
	AOS.init();
/*
	// 헤더
	var jbOffset = $('.pc_header').offset();
	$( window ).scroll( function() {
		if ( $( document ).scrollTop() > jbOffset.top) {
			$('.pc_header').addClass('scroll')
		}
		else {
			$('.pc_header').removeClass('scroll')
		}
	})
*/

	// 문의하기 퀵버튼
	$(".want-store").mouseover(function () {
		$(this).addClass("hover");
	})
	$(".want-store").mouseleave(function () {
		$(this).removeClass("hover");
	})


	// About - 스크롤
	if($(window).width() > 1280){
		$(window).scroll(function(){
			$(".about li:nth-child(even)").css({
				top:$(".about").height()/70-$(this).scrollTop()*.05
			});
		});
	}
});

/*index.php*/
$(function(){
$('#slider_div').slick({
	slide: 'div',        //슬라이드 되어야 할 태그 ex) div, li 
	infinite : true,     //무한 반복 옵션     
	slidesToShow : 1,        // 한 화면에 보여질 컨텐츠 개수
	slidesToScroll : 1,        //스크롤 한번에 움직일 컨텐츠 개수
	speed : 1000,     // 다음 버튼 누르고 다음 화면 뜨는데까지 걸리는 시간(ms)
	arrows : true,         // 옆으로 이동하는 화살표 표시 여부
	dots : true,         // 스크롤바 아래 점으로 페이지네이션 여부
	autoplay : true,            // 자동 스크롤 사용 여부
	autoplaySpeed : 10000,         // 자동 스크롤 시 다음으로 넘어가는데 걸리는 시간 (ms)
	pauseOnHover : true,        // 슬라이드 이동    시 마우스 호버하면 슬라이더 멈추게 설정
	vertical : false,        // 세로 방향 슬라이드 옵션
	prevArrow : "<button type='button' class='slick-prev'>Previous</button>",        // 이전 화살표 모양 설정
	nextArrow : "<button type='button' class='slick-next'>Next</button>",        // 다음 화살표 모양 설정
	dotsClass : "slick-dots",     //아래 나오는 페이지네이션(점) css class 지정
	draggable : true,     //드래그 가능 여부 
});

/*index2.php*/
$('#slider_div02').slick({
	slide: 'div',        //슬라이드 되어야 할 태그 ex) div, li 
	infinite : true,     //무한 반복 옵션     
	slidesToShow : 1,        // 한 화면에 보여질 컨텐츠 개수
	slidesToScroll : 1,        //스크롤 한번에 움직일 컨텐츠 개수
	speed : 1000,     // 다음 버튼 누르고 다음 화면 뜨는데까지 걸리는 시간(ms)
	arrows : true,         // 옆으로 이동하는 화살표 표시 여부
	dots : true,         // 스크롤바 아래 점으로 페이지네이션 여부
	autoplay : true,            // 자동 스크롤 사용 여부
	autoplaySpeed : 100000000,         // 자동 스크롤 시 다음으로 넘어가는데 걸리는 시간 (ms)
	pauseOnHover : true,        // 슬라이드 이동    시 마우스 호버하면 슬라이더 멈추게 설정
	vertical : false,        // 세로 방향 슬라이드 옵션
	prevArrow : "<button type='button' class='slick-prev'>Previous</button>",        // 이전 화살표 모양 설정
	nextArrow : "<button type='button' class='slick-next'>Next</button>",        // 다음 화살표 모양 설정
	dotsClass : "slick-dots",     //아래 나오는 페이지네이션(점) css class 지정
	draggable : true,     //드래그 가능 여부 
});

$('#slider_div03').slick({
	slide: 'div',        //슬라이드 되어야 할 태그 ex) div, li 
	infinite : true,     //무한 반복 옵션     
	slidesToShow : 1,        // 한 화면에 보여질 컨텐츠 개수
	slidesToScroll : 1,        //스크롤 한번에 움직일 컨텐츠 개수
	speed : 1000,     // 다음 버튼 누르고 다음 화면 뜨는데까지 걸리는 시간(ms)
	arrows : true,         // 옆으로 이동하는 화살표 표시 여부
	dots : true,         // 스크롤바 아래 점으로 페이지네이션 여부
	autoplay : true,            // 자동 스크롤 사용 여부
	autoplaySpeed : 10000,         // 자동 스크롤 시 다음으로 넘어가는데 걸리는 시간 (ms)
	pauseOnHover : true,        // 슬라이드 이동    시 마우스 호버하면 슬라이더 멈추게 설정
	vertical : false,        // 세로 방향 슬라이드 옵션
	prevArrow : "<button type='button' class='slick-prev'>Previous</button>",        // 이전 화살표 모양 설정
	nextArrow : "<button type='button' class='slick-next'>Next</button>",        // 다음 화살표 모양 설정
	dotsClass : "slick-dots",     //아래 나오는 페이지네이션(점) css class 지정
	draggable : true,     //드래그 가능 여부 
});

});

$(function(){
	$('.main_menu > li').mouseover(function(){
		$(this).find('.sub_menu').stop().show();
	});
	$('.main_menu > li').mouseleave(function(){
		$(this).find('.sub_menu').stop().hide();
	});
	
	var item_li = $('#section02 .box_text_area ul li');
	var img_li = $('#section03 .box_text_area .img_flex li');
	var imgitem_li = $('#section04 .box_text_area .img_flex li');
	
	$(item_li).mouseover(function(){
		$(this).find('h4').css('color','var(--main_pt)');
	});
	$(item_li).mouseleave(function(){
		$(this).find('h4').css('color','var(--ft_black)');
	});
	
	$(img_li).mouseover(function(){
		$(this).find('h4').css('color','var(--main_pt)');
	});
	$(img_li).mouseleave(function(){
		$(this).find('h4').css('color','var(--ft_black)');
	});
	
	$(imgitem_li).mouseover(function(){
		$(this).find('h4').css('color','var(--main_pt)');
	});
	$(imgitem_li).mouseleave(function(){
		$(this).find('h4').css('color','var(--ft_black)');
	});
	
	var submenu = $('.sub_menu > li.r_sub_menu');
	var left_submenu = $('.left_menu .r_sub_menu');
	
	$(submenu).mouseover(function(){
		$(this).find('.ssub_menu').stop().show();
	});
	$(submenu).mouseleave(function(){
		$(this).find('.ssub_menu').stop().hide();
	});
	
	$(left_submenu).mouseover(function(){
		$(this).find('.left_sub_menu').stop().show();
	});
	$(left_submenu).mouseleave(function(){
		$(this).find('.left_sub_menu').stop().hide();
	});
	
	
	//모바일


	$("#open_btn").click(function(){
	  $(".mob_menu").css('display','block');
	  $(this).hide();
	  $("#close_btn").css('display','block');
	});
	
	$("#close_btn").click(function(){
	  $(".mob_menu").css('display','none');
	  $(this).hide();
	  $("#open_btn").css('display','block');
	});
	
	var submenu = $('.mob_head_menu .sub_menu > li.r_sub_menu');
	$(submenu).click(function(){
		$(this).find('.ssub_menu').stop().show();
	});
	$(submenu).click(function(){
		$(this).find('.ssub_menu').stop().hide();
	});

});

//레프트메뉴고정
	
$(function(){
	 var rollHeader = 200;
	  $(window).scroll(function() {
		var scroll = getCurrentScroll();
		  if ( scroll >= rollHeader ) {
			   $('.fl_left .left_menu,.fl_right').addClass('scroll');
			}
			else {
				$('.fl_left .left_menu,.fl_right').removeClass('scroll');
			}
	  });
	function getCurrentScroll() {
		return window.pageYOffset || document.documentElement.scrollTop;
		}
});