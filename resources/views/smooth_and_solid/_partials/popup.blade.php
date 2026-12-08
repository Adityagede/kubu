<!-- pop up -->
<div class="pop-up-warning" id="popUpWarning">
  <div class="text-right m-4"  onclick="closePopUp()">
    <img alt="Close" src="{{ asset('smooth_and_solid/img/plus.png') }}" style="transform: rotate(45deg);animation-delay: 2s;cursor:pointer" width="25">
  </div>
  <div class="container pop-up-body position-absolute">
    <h3 class="mt-2 mb-2 text-18 text-center">{{$popup['pop_up_title']}}</h3>
    <div class="w-100 mb-3">
      <p>{!!$popup['pop_up_description']!!}</p>
    </div>
    @if($popup['pop_up_use_button'])
    <div class="w-100 text-center">
      <a href="{{$popup['pop_up_link_button']}}" class="btn btn-black text-white">
          {{$popup['pop_up_title_button']}}
      </a>
    </div>
    @endif
  </div>
</div>
<script type="text/javascript">
  function closePopUp() {
    document.getElementById("popUpWarning").style.display = "none";
  }
</script>
<style type="text/css">
    .root-2-line-p p{
        height: 42px;
    }
    .root-cut-p p:after{
        content: '...';
    }
    .root-cut-p p:not(:first-of-type){
        display: none !important;
    }
    .popup-news-img{
      z-index: 99;
      bottom: 0%;
      float: right;
      right: 0;
      width: 170px;
      position: absolute;
    }
    .pop-up-warning{
      position: fixed;
      width: 100%;
      top: 0;
      left: 0;
      bottom: 0;
      right: 0;
      z-index: 9999999;
      height: 100vh;
      background-color: rgb(35 35 35 / 88%);
    }
    .pop-up-body::-webkit-scrollbar {
      display: none;
    }
    .pop-up-body{
      overflow-y: scroll;
      height: auto;
      padding: 0 250px;
      width: 100%;
      position: absolute;
      top: 50px;
      color: #e6e6e6;
      letter-spacing: 0.5px;
    }
    @media (max-width:992px) {
      .popup-news-img{
        width: 110px;
      }
      .pop-up-body{
          padding:0 120px!important;
      }
    }
    @media (max-width:768px) {
      .popup-news-img{
        width: 70px;
      }
      .pop-up-body{
          padding:0 50px!important;
      }
    }
    @media (max-width:576px) {
        .popup-news-img{
          bottom: 3%;
          width: 70px;
        }
        .pop-up-body{
          overflow-y: scroll;
          height: 88vh!important;
          top: 50px!important;
          padding: 0 20px !important;
        }
    }
</style>