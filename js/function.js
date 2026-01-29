// $(document).ready(function(){
//   $('.slider').slick({
//     autoplay: true,         //自動再生
//     autoplaySpeed: 0,       //自動再生のスピード
//     speed: 35000,            //追加（スライドスピード
//     slidesToShow: 1,        //追加（スライドの表示枚数
//     cssEase: "linear",      //追加（スライドの動きを等速に
//     pauseOnHover: false,    //追加（ホバーしても止まらないように
//     pauseOnFocus: false,    //追加（フォーカスしても止まらないように
//     arrows: false,
//     dots: false,
//     variableWidth: true, // スライド幅の自動計算を無効
//     infinite: true, // 無限ループを有効にする
//   });
// });

$(document).ready(function(){
  $('.slider').slick({
    // variableWidth: true,
  slidesToShow: 1,
  slidesToScroll: 1,
  arrows: false,
  centerMode: true,
  centerPadding: '0',
  autoplay: true,
  speed: 60000,
  autoplaySpeed: 0,
  dots: false,
  cssEase: "linear",
  swipe: false,
  pauseOnFocus: false,
  pauseOnHover: false,
  responsive: [{
      breakpoint: 768,
        speed: 10000,
      }
  ]
});
});