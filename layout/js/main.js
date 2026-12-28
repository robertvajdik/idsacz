/* settings block start 
document.write('<link rel="stylesheet" href="settings/style.css" type="text/css">');
document.write('<script type="text/javascript" src="settings/js/jquery.cookies.min.js"></script>');
document.write('<script type="text/javascript" src="settings/js/main.js"></script>');
 settings block end */

var maxOfQuestions =26;  //max of questions

function open_product(value) 
{
   if (value.length > 0){
     var ver = getInternetExplorerVersion();  
       if (ver < 8.0){
           window.location = "products#"+value ;
       }else{
       window.location.href = "products#"+value ;
      }
   }
   // window.location.assign("products.html#"+value); 
 }  

function open_service(value) 
{
   if (value.length > 0){                     
     var ver = getInternetExplorerVersion();
       if (ver < 8.0){
            window.location = "services#"+value ;
       }else{
    //   window.location.href = 'services.html#'+value ;
         window.location.href = 'services#'+value ;
      
      }
   }
}                               


/* browser selection */
var ie8 = ($.browser.msie && $.browser.version == '8.0') ? true : false;

/* mobile */
var isMobile = false;
var isiPad = false;
function isMobile_f() {
    var array_mobileIds = new Array('iphone', 'android', 'ipad', 'ipod');
    var uAgent = navigator.userAgent.toLowerCase();
    for (var i=0; i<array_mobileIds.length; i++) {
		if(uAgent.search(array_mobileIds[i]) > -1) {
			isMobile = true;
			if(array_mobileIds[i] == 'ipad') isiPad = true;
		}
    }
}
isMobile_f();

function init_menu() {
	$('nav.main_menu a').click(function(e) {
		if(isMobile) {
			var parent = $(this).parent();
			if(((!parent.hasClass('expanded')) || $(this).attr('href') == '#') && (parent.find('ul').length > 0)) {
				$(this).parent().toggleClass('expanded');
				e.preventDefault();
			}
		}
	});
	
	build_responsive_menu();
}

function build_responsive_menu() {
	$('header nav.main_menu').append('<select />');
	$('header nav.main_menu select').append('<option value="" selected="selected">Navigation</option>');
	
	$('nav.main_menu li').each(function() {
		var child = $(this);
		
		var lnk = child.find('> a').clone();
		lnk.find('span').remove();
		
		var level = child.parents('ul').length - 1;
		var dash = '';
		for(i = 0; i < level; i++) {
			dash += '-';
		}
		
		var path = lnk.attr('href');
		var text = ' ' + dash +  ' ' + lnk.text();
		var opt = '<option value="' + path + '">' + text + '</option>';
		$('header nav.main_menu select').append(opt);
	});
	
	
	$('header nav.main_menu select').change(function() {
		window.location = $(this).find('option:selected').val();
	});
}

function init_sticky_footer() {
	var page_height = $('.wrapper').height();
	var window_height = $(window).height();
	if(page_height <= window_height) {
		if($('.wrapper').hasClass('sticky_footer')) {
			$('.wrapper').addClass('need');
			$('#content > .inner').css('padding-bottom', $('footer').outerHeight() + 'px');
		}
	}
}

function init_fields() {
	$('.w_def_text').each(function() {
		var text = $(this).attr('title');
		
		if($(this).val() == '') {
			$(this).val(text);
		}
	});
	
	$('.w_def_text').live('click', function() {
		var text = $(this).attr('title');
		
		if($(this).val() == text) {
			$(this).val('');
		}
		
		$(this).focus();
	});
	
	$('.w_def_text').live('blur', function() {
		var text = $(this).attr('title');
		
		if($(this).val() == '') {
			$(this).val(text);
		}
	});
	
	$('.custom_select').each(function() {
		$(this).css('opacity', '0');
		$(this).parent().append('<span />');
		var text = $(this).find('option:selected').html();
		$(this).parent().find('span').html(text);
	});
	
	$('.custom_select').live('change', function() {
		var text = $(this).find('option:selected').html();
		$(this).parent().find('span').html(text);
	});
}

function init_validation(target) {
	function validate(target) {
		var valid = true;
		$(target).find('.req').each(function() {
			if($(this).val() == '') {
				valid = false;
				$(this).parent().addClass('errored');
			}
			else {
				$(this).parent().removeClass('errored');
			}
		});
		return valid;
	}
	
	$('form.w_validation').live('submit', function(e) {
		var valid = validate(this);
		if(!valid) e.preventDefault();
	});
	
	if(target) {return validate(target);}
}

function init_pretty_photo() {
	if(!isMobile || isiPad) {
		$("a[data-rel^='prettyPhoto']").prettyPhoto({
			deeplinking : false,
			keyboard_shortcuts : false
		});
	}
}

function init_pic_hover() {
	$('.general_pic_hover_1').each(function() {
		if(!$(this).hasClass('initialized')) {
			$(this).addClass('initialized');
		}
		
		var no_fx = $(this).hasClass('no_fx');
		
		$(this).bind('mouseenter',function(e){
			var icon = $(this).find('.icons');
			var overlay = $(this).find('.info');
			
			if(no_fx) {
				if(!ie8) {
					overlay.show().css('opacity', '0');
					overlay.stop(true).delay(10).animate(
						{
							opacity : 1
						}, 200
					);
				}
				else {
					overlay.css('display', 'block');
				}
			}
			else {
				overlay.show().css('opacity', '0');
				overlay.stop(true).animate(
					{
						opacity : 1
					}, 200
				);
				
				var w = $(this).width();
				var h = $(this).height();
				var x = (e.pageX - $(this).offset().left - (w/2)) * ( w > h ? (h/w) : 1 );
				var y = (e.pageY - $(this).offset().top  - (h/2)) * ( h > w ? (w/h) : 1 );
				var direction = Math.round((((Math.atan2(y, x) * (180 / Math.PI)) + 180 ) / 90 ) + 3 )  % 4;
				
				
				/** do your animations here **/ 
				switch(direction) {
					case 0:
						/** animations from the TOP **/
						icon.css({
							'left' : '0px',
							'top' : '-100%',
							'right' : 'auto',
							'bottom' : 'auto'
						});
						icon.stop(true).delay(20).animate({
							top : 0
						}, 300);
					break;
					case 1:
						/** animations from the RIGHT **/
						icon.css({
							'left' : '100%',
							'top' : '0',
							'right' : 'auto',
							'bottom' : 'auto'
						});
						icon.stop(true).delay(20).animate({
							left : 0
						}, 300);
					break;
					case 2:
						/** animations from the BOTTOM **/
						icon.css({
							'left' : '0px',
							'top' : 'auto',
							'right' : 'auto',
							'bottom' : '-100%'
						});
						icon.stop(true).delay(20).animate({
							bottom : 0
						}, 300);
					break;
					case 3:
						/** animations from the LEFT **/
						icon.css({
							'left' : 'auto',
							'top' : '0',
							'right' : '100%',
							'bottom' : 'auto'
						});
						icon.stop(true).delay(20).animate({
							right : 0
						}, 300);
					break;
				}
			}
		});
		
		$(this).bind('mouseleave',function(e){
			var icon = $(this).find('.icons');
			var overlay = $(this).find('.info');
			
			if(no_fx) {
				if(!ie8) {
					overlay.stop(true).animate(
						{
							opacity : 0
						}, 200
					);
				}
				else {
					overlay.css('display', 'none');
				}
			}
			else {
				var w = $(this).width();
				var h = $(this).height();
				var x = (e.pageX - $(this).offset().left - (w/2)) * ( w > h ? (h/w) : 1 );
				var y = (e.pageY - $(this).offset().top  - (h/2)) * ( h > w ? (w/h) : 1 );
				var direction = Math.round((((Math.atan2(y, x) * (180 / Math.PI)) + 180 ) / 90 ) + 3 )  % 4;
				
				
				/** do your animations here **/ 
				switch(direction) {
					case 0:
						/** animations from the TOP **/
						icon.css({
							'left' : '0px',
							'top' : '0px',
							'right' : 'auto',
							'bottom' : 'auto'
						});
						icon.stop(true).animate({
							top : -h
						}, 300);
					break;
					case 1:
						/** animations from the RIGHT **/
						icon.css({
							'left' : 'auto',
							'top' : '0px',
							'right' : '0px',
							'bottom' : 'auto'
						});
						icon.stop(true).animate({
							right : -w
						}, 300);
					break;
					case 2:
						/** animations from the BOTTOM **/
						icon.css({
							'left' : '0px',
							'top' : 'auto',
							'right' : 'auto',
							'bottom' : '0px'
						});
						icon.stop(true).animate({
							bottom : -h
						}, 300);
					break;
					case 3:
						/** animations from the LEFT **/
						icon.css({
							'left' : '0px',
							'top' : '0px',
							'right' : 'auto',
							'bottom' : 'auto'
						});
						icon.stop(true).animate({
							left : -w
						}, 300);
					break;
				}
				
				overlay.stop(true).animate(
					{
						opacity : 0
					}, 200
				);
			}
		});

	});
}

function init_message_boxes() {
	$('.general_info_box .close').live('click', function() {
		$(this).parent().fadeOut(300);
	});
}

function init_blog_style_7() {
	$('.block_blog_type_7').isotope();
	$(window).resize(function() {
		$('.block_blog_type_7').isotope('reLayout');
	});
}

function init_blog_style_8() {
	$('.block_blog_type_8').isotope();
	$(window).resize(function() {
		$('.block_blog_type_8').isotope('reLayout');
	});
}

function updateURLParameter(url, param, paramVal){
    var newAdditionalURL = "";
    var tempArray = url.split("?");
    var baseURL = tempArray[0];
    var additionalURL = tempArray[1];
    var temp = "";
    if (additionalURL) {
        tempArray = additionalURL.split("&");
        for (i=0; i<tempArray.length; i++){
            if(tempArray[i].split('=')[0] != param){
                newAdditionalURL += temp + tempArray[i];
                temp = "&";
            }
        }
    }

    var rows_txt = temp + "" + param + "=" + paramVal;
    return baseURL + "?" + newAdditionalURL + rows_txt;
}

  
function init_faq_filter() {
//begin RV  
   var hash={};
       hash =  window.location.hash;
    if(hash != ''){
           try{
             var num=  hash.slice(1,hash.length);
           }catch (e){
              num=1;
           }
           var numOfQuestion = parseInt(num); 
           if(isNaN(numOfQuestion)==false) {             
           if ((numOfQuestion>0) && (numOfQuestion<=maxOfQuestions)){
                $("#ans"+numOfQuestion).removeClass('answer').addClass('answertest');
                
                //pojdmi hop   
                scrollToAnchor("que"+numOfQuestion);
             
             }else{ alert("WOW, number of question is out of range. Insert question between 1 to "+maxOfQuestions+".");}
         }
         
   }//if hash       
     

//end RV  
  var $container = $('#faq_container');
	
	$container.isotope({layoutMode : 'straightDown'});
	
	$('.block_faq #faq_filter a').live('click', function(e) {
		var selector = $(this).attr('href');
		if(selector == 'all') selector = '*'
		else selector = '.' + selector;
		
		$container.isotope({
			filter : selector
		});
		
		$('.block_faq #faq_filter li').removeClass('active');
		$(this).parent().addClass('active');
		
		e.preventDefault();
	});
	   /*
	$('.block_faq .question').live('click', function() {
		$(this).parent().toggleClass('expanded');
		$(this).next('.answer').toggle();
		$container.isotope('reLayout');
	});
       */
       
    /*   
   var $a=true;    
     	$('.block_faq .question').live('click', function() {
		$(this).parent().toggleClass('expanded');
  	if ($a==true){
    	$(this).next('.answertest').toggle().hide();
  	$a=false;
    }else{
    	$(this).next('.answertest').toggle().show();
    $a=true;
    }
    	$container.isotope('reLayout');
  	});  
      */ 
     
	$('.block_faq .question').live('click', function() {
		$(this).parent().toggleClass('expanded');
     var obj =$(this).nextAll(('.answer:first'));
              obj.toggle();
	//	$(this).next('.answer').toggle();
     
     var currentID =$(obj).attr('id');
     var lenghtOfID =currentID.length;  //4 v 5  
   
     var num=  currentID.slice(3,lenghtOfID);
     var ver = getInternetExplorerVersion();
      
    if ( ver > -1 )
    {       
        if ( ver > 8.0 ){
                 location.hash = +num;  
        }else{
                 window.location.hash = +num;    
            }
    }else{
                 location.hash = +num;
    }
    
    
  
      /*
     if ($.browser.msie  && parseInt($.browser.version, 9) ) {
       //alert('IE9 '); 
       history.replaceState({}, '', newURL);   //!important replace url without postback             
      } else {
      //  alert('Non IE9');
       history.pushState ({}, '', newURL);    
      }
      
      */
        
   	$container.isotope('reLayout');
	});
  
   /*
  	$('.block_faq .question').live('click', function() {
		$(this).parent().toggleClass('expanded');
		$(this).next('.answertest').toggle();
     
           
		$container.isotope('reLayout');
	});
  */
}

function getInternetExplorerVersion()
// Returns the version of Internet Explorer or a -1
// (indicating the use of another browser).
{
    var rv = -1; // Return value assumes failure.
    if (navigator.appName == 'Microsoft Internet Explorer')
    {
        var ua = navigator.userAgent;
        var re  = new RegExp("MSIE ([0-9]{1,}[\.0-9]{0,})");
    if (re.exec(ua) != null)
        rv = parseFloat( RegExp.$1 );
    }
    return rv;
}

//begin RV  
function scrollToAnchor(aid){
    var aTag = $("div[id='"+ aid +"']");
    $('html,body').animate({scrollTop: aTag.offset().top},'slow');
}

function getURLParameter(name) {
    return decodeURIComponent((new RegExp('[?|&]' + name + '=' + '([^&;]+?)(&|#|;|$)').exec(location.search)||[,""])[1].replace(/\+/g, '%20'))||null;
}

function getPlainURL(url){

    var searchIndex = url.indexOf("?");
    if (searchIndex == -1 ) return url;
    var sPageURL = url.substring(0, searchIndex );
    
   return sPageURL;
   
/*    var sURLVariables = sPageURL.split('&');
    for (var i = 0; i < sURLVariables.length; i++)
    {       
        var sParameterName = sURLVariables[i].split('=');      
        result[sParameterName[0]] = sParameterName[1];
    }
    return result;
*/
}
//end RV 

function init_filter() {
	var $container = $('#filtered_container');
	
	$container.isotope();
	
	$('#filter a').live('click', function(e) {
		var selector = $(this).attr('href');
		if(selector == 'all') selector = '*'
		else selector = '.' + selector;
		
		$container.isotope({
			filter : selector
		});
		
		$('#filter li').removeClass('active');
		$(this).parent().addClass('active');
		
		e.preventDefault();
	});
	
	$(window).resize(function() {
		$container.isotope('reLayout');
	});
}

function init_skills() {
	$('.block_levels .progress div').each(function() {
		var w = $(this).attr('data-level');
		$(this).animate({width : w + '%'}, 500);
	});
}

function init_slider_3(target) {
	var old_width = $(target).width();
	
	function init_slider() {
		$(target).roundabout({
			minScale : 0.45,
			minOpacity : 1,
			childSelector : 'li',
			responsive : true,
			btnNext : '.button_next',
			btnPrev : '.button_prev'
		});
	}
	
	$(window).resize(function() {
		var new_width = $(target).width();
		if(old_width != new_width) {
			old_width = new_width;
			$(target).roundabout('destroy');
			init_slider();
		}
	});
	
	init_slider();
}
 //begin RV
 $(window).on('hashchange', function() {
  var isFAQPage = -1;
   isFAQPage = window.location.href.indexOf('faq');
    if(isFAQPage>0){
        // console.log("This is faq page" +window.location.href.indexOf('faq')) ;
             //  	init_faq_filter();
      }
});
//end RV

$(document).ready(function() {
	init_sticky_footer();
	init_fields();
	init_pic_hover();
	init_validation();
	init_message_boxes();
	init_faq_filter();
	
	$('.block_to_top a').click(function(e) {
		$.scrollTo(0, 500);
		
		e.preventDefault();
	});
	  
	$('.tabel_tooltip').tooltip({
		position : 'top right',
		offset : [-5, -25],
		effect: 'fade'
	});
});

$(window).resize(function() {
	init_sticky_footer();
});

$(window).load(function() {
	init_blog_style_7();
	init_blog_style_8();
	init_filter();
	init_skills();
	init_sticky_footer();
});

$(function() {
	init_menu();
	init_pretty_photo();
	init_sticky_footer();
	
	$(function () {
		$('.block_portfolio_2 .item .image, .block_portfolio_3 .item .image, .block_portfolio_w_sidebar .item .image').bind('mouseenter', function() {
			$(this).find('.info').fadeIn(200);
		});
		
		$('.block_portfolio_2 .item .image, .block_portfolio_3 .item .image, .block_portfolio_w_sidebar .item .image').bind('mouseleave', function() {
			$(this).find('.info').fadeOut(100);
		});
	});
	
	$(function () {
		$('.block_portfolio_item_3 .image .frame').bind('mouseenter', function() {
			$(this).find('.hover').fadeIn(200);
		});
		
		$('.block_portfolio_item_3 .image .frame').bind('mouseleave', function() {
			$(this).find('.hover').fadeOut(100);
		});
	});
});