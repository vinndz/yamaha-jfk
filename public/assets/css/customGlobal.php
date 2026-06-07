/*****************************************************
*
*
* Author      : Yozze Emos
* Author Web  : yozzeemos.com - joemos.com - seaes.net
* Author Mail : me@yozzeemos.com | hello@yozzeemos.com | me@joemos.com | hello@joemos.com
* 
*
******************************************************/
<?php
    header("Content-type: text/css; charset: UTF-8");
?>
@import url("../../assets/vendor/fontawesome-free/css/fontawesome.min.css");

@font-face{
  font-family:'FontAwesome';
  src: url('font-face/font-awesome/fontawesome-webfont.eot?v=4.4.0');
  src: url('font-face/font-awesome/fontawesome-webfont.eot?#iefix&v=4.4.0') format('embedded-opentype'),
       url('font-face/font-awesome/fontawesome-webfont.woff2?v=4.4.0') format('woff2'),
       url('font-face/font-awesome/fontawesome-webfont.woff?v=4.4.0') format('woff'),
       url('font-face/font-awesome/fontawesome-webfont.ttf?v=4.4.0') format('truetype'),
       url('font-face/font-awesome/fontawesome-webfont.svg?v=4.4.0#fontawesomeregular') format('svg');
  font-weight:normal;
  font-style:normal
}

@font-face {
    font-family: 'NunitoExtraLight';
    src: url('font-face/nunito/Nunito-ExtraLight.ttf') format('truetype');
    font-style: normal;
    font-weight: normal;
    text-rendering: optimizeLegibility;
}

@font-face {
    font-family: 'NunitoLight';
    src: url('font-face/nunito/Nunito-Light.ttf') format('truetype');
    font-style: normal;
    font-weight: normal;
    text-rendering: optimizeLegibility;
}

@font-face {
    font-family: 'NunitoMedium';
    src: url('font-face/nunito/Nunito-Medium.ttf') format('truetype');
    font-style: normal;
    font-weight: normal;
    text-rendering: optimizeLegibility;
}

@font-face {
    font-family: 'NunitoRegular';
    src: url('font-face/nunito/Nunito-Regular.ttf') format('truetype');
    font-style: normal;
    font-weight: normal;
    text-rendering: optimizeLegibility;
}

@font-face {
    font-family: 'NunitoBold';
    src: url('font-face/nunito/Nunito-Bold.ttf') format('truetype');
    font-style: normal;
    font-weight: normal;
    text-rendering: optimizeLegibility;
}

@font-face {
    font-family: 'NunitoSemiBold';
    src: url('font-face/nunito/Nunito-Bold.ttf') format('truetype');
    font-style: normal;
    font-weight: normal;
    text-rendering: optimizeLegibility;
}

@font-face {
    font-family: 'NunitoExtraBold';
    src: url('font-face/nunito/Nunito-ExtraBold.ttf') format('truetype');
    font-style: normal;
    font-weight: normal;
    text-rendering: optimizeLegibility;
}

@font-face {
    font-family: 'NunitoBlack';
    src: url('font-face/nunito/Lato-black.ttf') format('truetype');
    font-style: normal;
    font-weight: normal;
    text-rendering: optimizeLegibility;
}

/* CSS Reset & Standart Site*/
.text-center {
  text-align: center;
}

.text-left {
  text-align: left
}

.text-right {
  text-align: right;
}

.text-justify {
  text-align: justify;
}

.float-right {
  float: right;
}

.float-left {
  float: left;
}

.clear {
  clear: both;
}

.layout-center {
  margin: 0 auto;
}

.hidden {
  visibility: hidden;
  display: none !important;
}

.no-resize {
  resize: none;
}

.no-overflow {
  overflow: hidden !important;
}

.no-margin-no-padding {
  margin:0;
  padding:0;
}
/* CSS Reset & Standart Site*/

html, body {
  outline:0 none !important;
  font-family: "NunitoMedium" !important;
  /*color: #444;*/
  overflow-x: hidden;
  margin: 0;
  padding: 0;

}

h1, h2, h3, h4, h5, h6, p {
  font-family: "NunitoMedium" !important;
}

label {
  font-weight: 700 !important;
  pointer-events: none;
  text-transform: uppercase;
  font-size: 10px;
  color: #222;
}

section {
  display: block;
  height: 100%;
  position: relative;
}

form {
  padding: 20px;
}

.alert {
  border-radius: 0;
  font-weight: 700;
  border-width: 2px;
  margin: 20px auto 20px auto;
}

.btn, .form-control {
  /*border-radius: 0;*/
}

.btn {
  /*padding: 13px;*/
  /*text-transform: uppercase;*/
  font-size: 14px;
}

.btn:focus {
  outline: 0 none !important;
}

.form-control {
  /*padding: 22px 15px 22px 15px !important;*/
  border: 2px solid #999;
  font-size: 12px;
  font-family:"NunitoMedium";
  color:#222;
}

.form-control:focus {
  box-shadow: inherit;
  border-color: #666;
}

.form-error {
  text-transform: uppercase;
  font-family: "NunitoMedium";
  font-size: 10px;
  margin-top: -30px;
  color: #a94442;
}

footer img {
  width: 40px;
  height: 40px;
  display: inline !important;
  margin: 20px 7px 20px 7px; 
}

/*
footer p {
  margin: 0;
  padding: 10px 0 0 0;
  font-size: 15px;
  font-weight: 700;
}

*/

.yozzeemos-logo {
  width: 120px;
  height: 120px;
  margin: 0 auto;
  background: url("../images/logo-yozzeemos-black.png") no-repeat center bottom;
  background-size: contain;
}

footer img {
  opacity: 0.8;
}

footer img:hover {
  opacity: 1;
}

.scrollToTop        {width:40px;height:40px;padding:10px;background: #1f1f1f;color:#fff;position:fixed;bottom:50px;right:20px;display:none;cursor:pointer;opacity:0.8;}
.scrollToTop:hover  {text-decoration:none;opacity:1;}
.scrollToTop h4     {margin:0;padding:0;line-height:0;text-align:center;}


/*==========  Mobile First Method  ==========*/
/*
     Custom, iPhone Retina 
    @media only screen and (min-width : 320px) {

    }

    /Extra Small Devices, Phones 
    @media only screen and (min-width : 480px) {

    }

     Small Devices, Tablets 
    @media only screen and (min-width : 768px) {

    }

     Medium Devices, Desktops 
    @media only screen and (min-width : 992px) {

    }

     Large Devices, Wide Screens 
    @media only screen and (min-width : 1200px) {

    }
*/


    /*==========  Non-Mobile First Method  ==========*/

    /* Large Devices, Wide Screens */
    @media only screen and (max-width : 1200px) {
      /*.section-header {-webkit-background-size:contain;-moz-background-size:contain;-o-background-size:contain;background-size:contain;width:100vw;height:100vh;}*/
    }

    /* Medium Devices, Desktops */
    @media only screen and (max-width : 992px) {
      .others-link {text-align: center;}
      .scrollToTop {bottom:67px;right:10px;}
    }

    /* Small Devices, Tablets */
    @media only screen and (max-width : 768px) {
      .others-link {text-align:center;}
      .navbar-toggle {margin-top:20px !important;}
    }

    /* Extra Small Devices, Phones */ 
    @media only screen and (max-width : 480px) {
      .scrollToTop {bottom:85px;}
    }

    /* Custom, iPhone Retina */ 
    @media only screen and (max-width : 320px) and (orientation: portrait) {
      .scrollToTop {bottom:85px;}
    }




.whoami_bgDark {
  background-color: #5a5c69;
  background-image: linear-gradient(180deg, #5a5c69 10%, #6a6c69 100%);
}

.sidebar .sidebar-brand-icon img {
  width: 50px !important;
}

.sidebar .sidebar-card img {
  text-align: center;
  margin:10px auto 10px auto;
  width: 30px;
  height: 30px;
  display: inline !important;
  margin-right: 2px;
  margin-left: 2px;
}

.topbar .img-profile {
  height: auto !important;
}

.whoami_headingPages h1 {
  font-weight: 600;
}

.whoami_generateWrap a {
  margin: 2px;
}

table td, table tr, table, tbody, .dataTables, .dataTables td, .dataTables tr {
  font-size: 14px !important;
  text-transform: capitalize !important;
}

select, option {
  font-family: "NunitoMedium" !important;
}

.dataTables_wrapper label {
  pointer-events: inherit !important;
}

div.dataTables_wrapper, div.dataTables_paginate {
  font-size: 14px !important;
}

.sidebar .sidebar-card p {
  word-break: break-all !important;
}