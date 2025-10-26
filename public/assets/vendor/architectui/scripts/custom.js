//New Custome
$('document').ready(function(){
$('.select2').select2();
  $(".vertical-nav-menu").metisMenu();
  $(".close-sidebar-btn").click(function(){
    $(".app-container").toggleClass("closed-sidebar");
    $(".close-sidebar-btn").toggleClass("is-active");
    $(".logo-src img").toggleClass("small");
    $(".brand").toggleClass("hide");
    $(".scrollbar-sidebar").toggleClass("m-top-0");
  });
  $(".mobile-toggle-nav").click(function(){
    $(this).toggleClass("is-active");
    $(".app-container").toggleClass("sidebar-mobile-open");
  });
  $(".mobile-toggle-header-nav").click(function(){
    $(this).toggleClass("active");
    $(".app-header__content").toggleClass("header-mobile-open");
  });

  $(".navigation-list").click(function(){
    $(".navigation-list").removeClass('mm-active');
    $(this).addClass('mm-active');
    $(".app-container").removeClass("sidebar-mobile-open");
  });


  $(".app-sidebar").hover(function() {
    if($(".app-container").hasClass("closed-sidebar")){
      $(".logo-src img").addClass("hide");
      $(".scrollbar-sidebar").addClass("m-top-0-up");
    }

  }, function() {
    if($(".app-container").hasClass("closed-sidebar")){
      $(".logo-src img").removeClass("hide");
      $(".scrollbar-sidebar").removeClass("m-top-0-up");
    }
  });

  new PerfectScrollbar(".scrollbar-sidebar",{wheelSpeed:2,wheelPropagation:!1,minScrollbarLength:20});
});
function loadPage(x){
    $(".hamburger").removeClass("is-active");
    $('#content').empty();
    $('#loading').show();
    $('#content').load(x);
  }

function loadPageInner(x){
  $('#content-inner').empty();
  $('#loading-inner').show();
  $('#content-inner').load(x);
}


  function process1(param){
    $(param).addClass('buttonload');
    $(param).html('<i class="fa fa-sync fa-spin"></i> Processed...');
    $(param).prop('disabled',true);
    $(param).click(function(){return false;});
  }

  function process_done1(param,text){
    $(param).removeClass('buttonload');
    $(param).html(text);
    $(param).prop('disabled',false);
    $(param).click(function(){return true;});
  }

  function totop(){
    $("html").animate({ scrollTop: 0 }, "fast");
  }


  function autoseparator(Num){
    // Num = x.replace(".", ",");
    // Num=Number(Num);
    Num += '';
        Num = Num.replace('.', ''); Num = Num.replace('.', ''); Num = Num.replace('.', '');
        Num = Num.replace('.', ''); Num = Num.replace('.', ''); Num = Num.replace('.', '');
        x = Num.split('.');
        x1 = x[0];
        x2 = x.length > 1 ? '.' + x[1] : '';
        var rgx = /(\d+)(\d{3})/;
        while (rgx.test(x1))
            x1 = x1.replace(rgx, '$1' + '.' + '$2');
        return x1 + x2;
  }

  function autoseparatorShow(Num){
    Num=Number(Num).toFixed(2)+'';
    var Numb=Num.split('.');
    console.log(Numb.length);
    if(Numb.length>1){
        a=autoseparator(Numb[0]);
        b=Numb[1];
        c=a+','+b;
    }else{
        c=autoseparator(Numb[0]);
    }

    return c;
  }

  function removeSeparator(Num){
    if(Num!=''){
        var x=Num.split(',');
        a=x[0].replace(/\./g,'');
        b=x[1];
        c=a+'.'+b;
    }else{
        c=0;
    }

    return c;
  }





