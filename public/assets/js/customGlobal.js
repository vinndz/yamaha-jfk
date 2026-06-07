$(document).ready(function() {

/** sb admin start **/
(function($) {
  "use strict"; // Start of use strict

  // Toggle the side navigation
  $("#sidebarToggle, #sidebarToggleTop").on('click', function(e) {
    $("body").toggleClass("sidebar-toggled");
    $(".sidebar").toggleClass("toggled");
    if ($(".sidebar").hasClass("toggled")) {
      $('.sidebar .collapse').collapse('hide');
    };
  });

  // Close any open menu accordions when window is resized below 768px
  $(window).resize(function() {
    if ($(window).width() < 768) {
      $('.sidebar .collapse').collapse('hide');
    };
    
    // Toggle the side navigation when window is resized below 480px
    if ($(window).width() < 480 && !$(".sidebar").hasClass("toggled")) {
      $("body").addClass("sidebar-toggled");
      $(".sidebar").addClass("toggled");
      $('.sidebar .collapse').collapse('hide');
    };
  });

  // Prevent the content wrapper from scrolling when the fixed side navigation hovered over
  $('body.fixed-nav .sidebar').on('mousewheel DOMMouseScroll wheel', function(e) {
    if ($(window).width() > 768) {
      var e0 = e.originalEvent,
        delta = e0.wheelDelta || -e0.detail;
      this.scrollTop += (delta < 0 ? 1 : -1) * 30;
      e.preventDefault();
    }
  });

  // Scroll to top button appear
  $(document).on('scroll', function() {
    var scrollDistance = $(this).scrollTop();
    if (scrollDistance > 100) {
      $('.scroll-to-top').fadeIn();
    } else {
      $('.scroll-to-top').fadeOut();
    }
  });

  // Smooth scrolling using jQuery easing
  $(document).on('click', 'a.scroll-to-top', function(e) {
    var $anchor = $(this);
    $('html, body').stop().animate({
      scrollTop: ($($anchor.attr('href')).offset().top)
    }, 1000, 'easeInOutExpo');
    e.preventDefault();
  });

})(jQuery); // End of use strict
/** sb admin end **/


var loading = "Loading, please wait.. <img src='../../../assets/images/loading.gif'>";
var error_required = "Can't leave empty.";
var get_pages_title = $(".section-centered").text();

function addHtmlClass() 
{

  $("html").addClass("no-overflow");

}

function removeHtmlClass() 
{

  $("html").removeClass("no-overflow");

}

function addLoading () 
{

  $("html").find("div:first").addClass("loading");

}

function removeLoading () 
{

  $("body .loading").removeClass("loading");

}

// dashboard report
  $("body #pageDashboard").html(loading); 
  $("body #pageDashboard").load("armys/dashboard/showData.php", function() 
  {

    $(document).on("click", "#refreshDashboardReport", function(e) 
    {
      
      location.reload();
    
    });
    
    /* copt button
    $(".btn-copy").click(function(){
        $("#copyToChat").select();
      document.execCommand("copy"); 
    alert("Copied On clipboard");
    });
    */

    //copy button    
    $("html body").on('click', '.btn-copy', function() {       
      var range = document.createRange();
      range.selectNode(document.getElementById("copyToChat"));
      window.getSelection().removeAllRanges(); // clear current selection
      window.getSelection().addRange(range); // to select text
      document.execCommand("copy");
      window.getSelection().removeAllRanges();// to deselect
      alert("Copied On clipboard");
    });

    $("#pageDashboard .dataTables").dataTable({
      //"paging": true,
      //"ordering": true,
      //"info": true,
      //"scrollCollapse": true,
      //"scrollX": true,
      //"scrollY": 500,
      //"fixedColumns": {
      //  leftColumns: 1
      //},
      "oLanguage": {
        "sEmptyTable": "No data available in table"
      },
      "iDisplayLength": 7,
      "aLengthMenu": [[7, 10, 25, 50, 100, -1], [7, 10, 25, 50, 100, "All"]]
    });

  });
// dashboard report

// dashboard report
$("body #pageLigaSalesman").html(loading); 
$("body #pageLigaSalesman").load("armys/viewLigaSalesman/showData.php", function() 
{

});
// dashboard report


// spk Parse dpack
  $("#pageSpkParseDpack").html(loading); 
  $("#pageSpkParseDpack").load("armys/spkParseDpack/showData.php", function() 
  {

    $("body #parseArrayPaste").bind("keyup blur keydown",function()
    { 
        var node = $(this);
        $(this).val(node.val().replace(/[\t\n]/g,"|") ); 
        //return false;
    });

    $("body #pageSpkParseDpack").on("click", "#buttonArrayParseDpack", function(e) 
    {
      e.preventDefault();
      var parseArrayPaste = $("#parseArrayPaste").val();

      
      $.ajax({
        type: "POST",
        url: "armys/others/parseArray.php",
        data: {arrayParse: parseArrayPaste}, 
          success: function(response) 
          { 
            // if (response.indexOf("Wrong array parse.") > -1 || response.indexOf("No data parsed.") > -1) //advanced
            if (response == "Wrong array parse." || response == "No data parsed.") // simple
            {
              $("#parseArrayResult").val(response);
            }
            else
            {
              $("#parseArrayResult").val(response);
              $("#buttonLockResultArrayParse").removeAttr("disabled");
            }
          }
      });
      

      $.ajax({
        type: "POST",
        dataType: "json",
        url: "armys/others/parseJson.php",
        data: {arrayParse: parseArrayPaste}, 
          success: function(response) 
          { 

            // if (response.indexOf("Wrong array parse.") > -1 || response.indexOf("No data parsed.") > -1) //advanced
            if (response == "Wrong array parse." || response == "No data parsed.") // simple
            {

              $("#parseArrayResult").val(response);
            
            }
            else
            {

              $("[name='parseArrayResultHide']").val(JSON.stringify(response));

              $("[name='interestMotorType']").val(response.interestMotorType);

              var interestMotorType = $("body #pageSpkParseDpack [name='interestMotorType']").find("option:selected").val();
              $.ajax({
                type: "POST",
                url: "armys/others/getModelColor.php",
                data: {modelName: interestMotorType},
                  success: function(response) 
                  { 
        
                    $("body #pageSpkParseDpack .interestMotorColorDisabled").nextAll("option").remove();  
                    $("body #pageSpkParseDpack [name='interestMotorColor']").append(response);
        
                  }
              });

            }

          }
      });

      $("#parseArrayPaste, #parseArrayResult, #buttonArrayParse, #buttonLockResultArrayParse").attr("disabled", "disabled");

    });

    $("body #pageSpkParseDpack").on("change", "[name='purchaseMethod']", function() 
    {
      
      var purchaseMethod = $(this).find("option:selected").val();

      if (purchaseMethod == "CASH") 
      {

        $("[name='leasingName']").attr("disabled", "disabled");
        $("[name='downPayment']").attr("disabled", "disabled");
        $("[name='tenor']").attr("disabled", "disabled");
        $("[name='installmentPayment']").attr("disabled", "disabled");
        $("[name='leasingName'], [name='downPayment'], [name='tenor'], [name='installmentPayment']").val("");

      } 
      else
      {

        $("[name='leasingName']").removeAttr("disabled", "disabled");
        $("[name='downPayment']").removeAttr("disabled", "disabled");
        $("[name='tenor']").removeAttr("disabled", "disabled");
        $("[name='installmentPayment']").removeAttr("disabled", "disabled");

      }

    });

    $("body #pageSpkParseDpack").on("keyup", "[name='manPowerId']", function() 
    {
      
      var manPowerId = $(this).val();

      $.ajax({
        type: "POST",
        dataType: "json",
        url: "armys/others/getDealerName.php",
        data: {manPowerId: manPowerId}, 
          success: function(response) 
          { 
            
              $("[name='manPowerName']").val(response.manPowerName);
              $("[name='dealerCode']").val(response.dealerCode);
              $("[name='dealerName']").val(response.dealerName);

          }
      });

    });

    // related model name -> model color -> down payment
    $("body #pageSpkParseDpack").on("change", "[name='interestMotorType']", function() 
    {

      var modelName = $(this).find("option:selected").val();
      $.ajax({
        type: "POST",
        url: "armys/others/getModelColor.php",
        data: {modelName: modelName},
          success: function(response) 
          { 

            $("body #pageSpkParseDpack .interestMotorColorDisabled").nextAll("option").remove();  
            $("body #pageSpkParseDpack [name='interestMotorColor']").append(response);

          }
      });

    });

    $("body #pageSpkParseDpack").on("click", "#resetSpkParse", function() 
    {

      //e.preventDefault();
      $("#parseArrayPaste, #parseArrayResult, #buttonArrayParse").removeAttr("disabled");
      $("#buttonLockResultArrayParse, #submitSpkParse").attr("disabled", "disabled");
      $("#parseArrayPaste, #parseArrayResult, [name='manPowerId'], [name='manPowerName'], [name='dealerCode'], [name='dealerName'], [name='installmentPayment']").val("")
      $("[name='downPayment'], [name='tenor'], [name='installmentPayment']").removeAttr("disabled");
      $("body #pageSpkParse [name='customerProvince']").find('option:eq(0)').prop('selected', true);
      $("body #pageSpkParse [name='customerCity']").find('option:eq(0)').prop('selected', true);
      $("body #pageSpkParse [name='customerDistrict']").find('option:eq(0)').prop('selected', true);
      $("body #pageSpkParse [name='modelName']").find('option:eq(0)').prop('selected', true);
      $("body #pageSpkParse [name='modelColorName']").find('option:eq(0)').prop('selected', true);
      $("body #pageSpkParse [name='downPayment']").find('option:eq(0)').prop('selected', true);
      $("body #pageSpkParse [name='tenor']").find('option:eq(0)').prop('selected', true);
      $("body #pageSpkParse [name='estimationReadyStock']").find('option:eq(0)').prop('selected', true);
      $("body #pageSpkParse [name='dayOfSurvey']").find('option:eq(0)').prop('selected', true);
      $("body #pageSpkParse [name='monthOfSurvey']").find('option:eq(0)').prop('selected', true);
      $("body #pageSpkParse [name='hourOfSurvey']").find('option:eq(0)').prop('selected', true);
      $("body #pageSpkParse [name='minuteOfSurvey']").find('option:eq(0)').prop('selected', true);
      $("body #pageSpkParse [name='dealerAdjust']").find('option:eq(0)').prop('selected', true);
      //$("body #pageSpkParse [name='customerProvince']").val($("[name='customerProvince'] option:eq(0)").val()); <- this script is work
      $("body #pageSpkParse .customerCityDisabled, body #pageSpkParse .customerDistrictDisabled, body #pageSpkParse .modelColorNameDisabled, body #pageSpkParse .downPaymentDisabled, body #pageSpkParse .tenorDisabled").nextAll("option").remove(); 
      $("[name='parseArrayResultHide']").val("");
    });

    $("body #pageSpkParseDpack").on("click", "#refreshSpkParseDpackData", function(e) 
    {
    
      location.reload();
    
    });

    $("#pageSpkParseDpack").on("click", "#Create, #Update, #View", function() 
    {

      addHtmlClass();
      $("#ModalFullScreen .modal-body").html(loading); 

      var title    = ".modal-title";
      var button   = $(this).attr("id");
      var dataSend   = $(this).attr("dataSend");
      var dataAction = $(this).attr("dataAction");
      

      $.post("armys/spkParseDpack/form.php", {id: dataSend, button: button}, function(response) 
      {
        
        $("#ModalFullScreen .modal-body").html(response);
        
      });

      if (button == "Create") 
      {

        $('#ModalFullScreen').modal({backdrop: 'static', keyboard: false});
        $(title).text("Create " + get_pages_title);

      } 
      else if (button == "View") 
      {

          $('#ModalFullScreen').modal({backdrop: 'static', keyboard: false});
          $(title).text("View " + get_pages_title);

      }
      else if (button == "Update") 
      {

        $('#ModalFullScreen').modal({backdrop: 'static', keyboard: false});
        $(title).text("Update " + get_pages_title);

      }

    });

    $("#pageSpkParseDpack").on("click", "#Delete", function() 
    {

      addHtmlClass();

      var title      = ".modal-title";
      var button     = $(this).attr("id");
      var dataSend   = $(this).attr("dataSend");
      var dataAction = $(this).attr("dataAction");
      

      $.post("armys/spkParseDpack/action.php", {id: dataSend, action: dataAction}, function(response) 
      {
        
        $("#modalAlert .show-alert").html(response);

          if ($("body #modalAlert .show-alert .alert-success").length == true) 
          {

            $("body #modalAlert .close").hide();
            
            setTimeout(function() 
            { 

              location.reload();

            }, 3000); 

          } 
          else 
          {

            $("body #modalAlert .close").show();

          } 
        
      });

      if (button == "Delete") 
      {

        $('#modalAlert').modal({backdrop: 'static', keyboard: false});
        $(title).text("Delete Data" + get_pages_title);
        $("body #modalAlert .close").hide();

      }

    });

    //submit spk
    $("body #pageSpkParseDpack").on("click", ".buttonSubmitSpk", function(e) 
    {

      $('#modalAlert').modal({backdrop: 'static', keyboard: false});

      var parseArrayResultHide  = $("[name='parseArrayResultHide']").val();
      var dataFromMenu          = $("[name='dataFromMenu']").val();
      var boothType             = $("[name='boothType']").val();
      var spkType               = $("[name='spkType']").val();
      var manPowerId            = $("[name='manPowerId']").val();
      var manPowerName          = $("[name='manPowerName']").val();
      var dealerCode            = $("[name='dealerCode']").val();
      var dealerName            = $("[name='dealerName']").val();
      var interestMotorType     = $("[name='interestMotorType']").val();
      var interestMotorColor    = $("[name='interestMotorColor']").val();
      var purchaseMethod        = $("[name='purchaseMethod']").val();
      var leasingName           = $("[name='leasingName']").val();
      var downPayment           = $("[name='downPayment']").val();
      var tenor                 = $("[name='tenor']").val();
      var installmentPayment    = $("[name='installmentPayment']").val();
      var customerAvailable     = $("[name='customerAvailable']").val();
      var action                = $("[name='action']").val();

      $.ajax({
        type: "POST",
        url: "armys/spkParseDpack/action.php", 
        //dataType: "json",
        data: {action: action, parseArrayResultHide: parseArrayResultHide, dataFromMenu: dataFromMenu, boothType: boothType, spkType: spkType, manPowerId: manPowerId, manPowerName: manPowerName, dealerCode: dealerCode, dealerName: dealerName, interestMotorType: interestMotorType, interestMotorColor: interestMotorColor, purchaseMethod: purchaseMethod, leasingName: leasingName, downPayment: downPayment, tenor: tenor, installmentPayment: installmentPayment, customerAvailable: customerAvailable}, 
        success: function(response) 
        { 

          $("body #modalAlert .show-alert").html(response);

          if ($("body #modalAlert .show-alert .alert-success").length == true) 
          {

            //$("body #modalAlert .close").hide();

            $("body #modalAlert #buttonCreatePdfSendMail").removeAttr("disabled");
            
            // setTimeout(function() 
            // { 

            //   location.reload();

            // }, 3000); 

          } 
          else 
          {

            $("body #modalAlert .close").show();

          } 

        }
      });// $.post

    }); 
    //submit spk

    $("#pageSpkParseDpack .dataTables").dataTable({

      //"paging": true,
      //"ordering": true,
      //"info": true,
      //"scrollCollapse": true,
      //"scrollX": true,
      //"scrollY": 500,
      //"fixedColumns": {
      //  leftColumns: 1
      //},
      "oLanguage": {
        "sEmptyTable": "No data available in table"
      },
      "iDisplayLength": 7,
      "aLengthMenu": [[7, 10, 25, 50, 100, -1], [7, 10, 25, 50, 100, "All"]]

    });

    //regex only numeric in down payment and tenor
    $("body #pageSpkParseDpack").on("keyup", "[name='downPayment'], [name='tenor']", function() 
    {
  
      this.value = this.value.replace(/[^0-9]/g,'');
    
    });
    //regex only numeric in down payment and tenor

  });

// spk Parse dpack



// spk Parse gform
  $("#pageSpkParseGfrom").html(loading); 
  $("#pageSpkParseGform").load("armys/spkParseGform/showData.php", function() 
  {


    $("body #parseArrayPaste").bind("keyup blur keydown",function()
    { 
        var node = $(this);
        $(this).val(node.val().replace(/[\t\n]/g,"|") ); 
        //return false;
    });

    $("body #pageSpkParseGform").on("click", "#buttonArrayParseGform", function(e) 
    {
      e.preventDefault();
      var parseArrayPaste = $("#parseArrayPaste").val();

      
      $.ajax({
        type: "POST",
        url: "armys/others/parseArrayGform.php",
        data: {arrayParse: parseArrayPaste}, 
          success: function(response) 
          { 
            // if (response.indexOf("Wrong array parse.") > -1 || response.indexOf("No data parsed.") > -1) //advanced
            if (response == "Wrong array parse." || response == "No data parsed.") // simple
            {
              $("#parseArrayResult").val(response);
            }
            else
            {
              $("#parseArrayResult").val(response);
              $("#buttonLockResultArrayParse").removeAttr("disabled");
            }
          }
      });
      

      $.ajax({
        type: "POST",
        dataType: "json",
        url: "armys/others/parseJsonGform.php",
        data: {arrayParse: parseArrayPaste}, 
          success: function(response) 
          { 

            // if (response.indexOf("Wrong array parse.") > -1 || response.indexOf("No data parsed.") > -1) //advanced
            if (response == "Wrong array parse." || response == "No data parsed.") // simple
            {

              $("#parseArrayResult").val(response);
            
            }
            else
            {

              $("[name='parseArrayResultHide']").val(JSON.stringify(response));

              $("[name='manPowerId']").val(response.manPowerId);
              $("[name='customerProvince']").val(response.customerProvince);
              $("[name='modelName']").val(response.modelName);
              $("[name='purchaseMethod']").val(response.purchaseMethod);

              if (response.purchaseMethod == "CASH") 
              {

                $("[name='leasingName']").attr("disabled", "disabled");
                $("[name='downPayment']").attr("disabled", "disabled");
                $("[name='tenor']").attr("disabled", "disabled");
                $("[name='installmentPayment']").attr("disabled", "disabled");
                $("[name='leasingName'], [name='downPayment'], [name='tenor'], [name='installmentPayment']").val("");

              }
              else
              {

                $("[name='leasingName']").removeAttr("disabled", "disabled");
                $("[name='downPayment']").removeAttr("disabled", "disabled");
                $("[name='tenor']").removeAttr("disabled", "disabled");
                $("[name='installmentPayment']").removeAttr("disabled", "disabled");

                $("[name='leasingName']").val(response.leasingName);
                $("[name='downPayment']").val(response.downPayment);
                $("[name='tenor']").val(response.tenor);
                $("[name='installmentPayment']").val(response.installmentPayment);

              }

              $("body #pageSpkParseGform").on("change", "[name='purchaseMethod']", function() 
              {
                
                var purchaseMethod = $(this).find("option:selected").val();
          
                if (purchaseMethod == "CASH") 
                {
          
                  $("[name='leasingName']").attr("disabled", "disabled");
                  $("[name='downPayment']").attr("disabled", "disabled");
                  $("[name='tenor']").attr("disabled", "disabled");
                  $("[name='installmentPayment']").attr("disabled", "disabled");
                  $("[name='leasingName'], [name='downPayment'], [name='tenor'], [name='installmentPayment']").val("");
          
                } 
                else
                {
          
                  $("[name='leasingName']").removeAttr("disabled", "disabled");
                  $("[name='downPayment']").removeAttr("disabled", "disabled");
                  $("[name='tenor']").removeAttr("disabled", "disabled");
                  $("[name='installmentPayment']").removeAttr("disabled", "disabled");
  
                  $("[name='leasingName']").val(response.leasingName);
                  $("[name='downPayment']").val(response.downPayment);
                  $("[name='tenor']").val(response.tenor);
                  $("[name='installmentPayment']").val(response.installmentPayment);
          
                }
          
              });


              // get city
                var province_name = $("body #pageSpkParseGform [name='customerProvince']").find("option:selected").val();
                $.ajax({
                  type: "POST",
                  url: "armys/others/getCity.php",
                  data: {province_name: province_name},
                    success: function(response) 
                    { 
        
                      $("body #pageSpkParseGform .customerCityDisabled").nextAll("option").remove();  
                      $("body #pageSpkParseGform .customerDistrictDisabled").nextAll("option").remove(); 
                      $("body #pageSpkParseGform [name='customerCity']").append(response);
        
                    }
                });

                var modelName = $("body #pageSpkParseGform [name='modelName']").find("option:selected").val();
                $.ajax({
                  type: "POST",
                  url: "armys/others/getModelColor.php",
                  data: {modelName: modelName},
                    success: function(response) 
                    { 
          
                      $("body #pageSpkParseGform .modelColorNameDisabled").nextAll("option").remove();  
                      $("body #pageSpkParseGform [name='modelColor']").append(response);
          
                    }
                });
          

            }

          }
      });

      $("#parseArrayPaste, #parseArrayResult, #buttonArrayParse, #buttonLockResultArrayParse").attr("disabled", "disabled");

    });

    $("body #pageSpkParseGform").on("keyup", "[name='manPowerId']", function() 
    {
      
      var manPowerId = $(this).val();

      $.ajax({
        type: "POST",
        dataType: "json",
        url: "armys/others/getDealerName.php",
        data: {manPowerId: manPowerId}, 
          success: function(response) 
          { 
            
              $("[name='manPowerName']").val(response.manPowerName);
              $("[name='dealerCode']").val(response.dealerCode);
              $("[name='dealerName']").val(response.dealerName);

          }
      });

    });

    $("body #pageSpkParseGform").on("change", "[name='customerProvince']", function() 
    {

      var province_name = $(this).find("option:selected").val();
        $.ajax({
          type: "POST",
          url: "armys/others/getCity.php",
          data: {province_name: province_name},
            success: function(response) 
            { 

              $("body #pageSpkParseGform .customerCityDisabled").nextAll("option").remove();  
              $("body #pageSpkParseGform .customerDistrictDisabled").nextAll("option").remove(); 
              $("body #pageSpkParseGform [name='customerCity']").append(response);

            }
        });

    });

    $("body #pageSpkParseGform").on("change", "[name='customerCity']", function() 
    {

      var city_name = $(this).find("option:selected").val();
        $.ajax({
          type: "POST",
          url: "armys/others/getDistrict.php",
          data: {city_name: city_name}, 
            success: function(response) 
            { 

              $("body #pageSpkParseGform .customerDistrictDisabled").nextAll("option").remove();  
              $("body #pageSpkParseGform [name='customerDistrict']").append(response);

            }
        });

    });

    // related model name -> model color -> down payment
    $("body #pageSpkParseGform").on("change", "[name='modelName']", function() 
    {

      var modelName = $(this).find("option:selected").val();
      $.ajax({
        type: "POST",
        url: "armys/others/getModelColor.php",
        data: {modelName: modelName},
          success: function(response) 
          { 

            $("body #pageSpkParseGform .modelColorNameDisabled").nextAll("option").remove();  
            $("body #pageSpkParseGform [name='modelColorName']").append(response);

          }
      });

    });

    $("body #pageSpkParseGform").on("click", "#resetSpkParse", function() 
    {

      //e.preventDefault();
      $("#parseArrayPaste, #parseArrayResult, #buttonArrayParse").removeAttr("disabled");
      $("#buttonLockResultArrayParse, #submitSpkParse").attr("disabled", "disabled");
      $("#parseArrayPaste, #parseArrayResult, [name='manPowerId'], [name='manPowerName'], [name='dealerCode'], [name='dealerName'], [name='installmentPayment']").val("")
      $("[name='downPayment'], [name='tenor'], [name='installmentPayment']").removeAttr("disabled");
      $("body #pageSpkParse [name='customerProvince']").find('option:eq(0)').prop('selected', true);
      $("body #pageSpkParse [name='customerCity']").find('option:eq(0)').prop('selected', true);
      $("body #pageSpkParse [name='customerDistrict']").find('option:eq(0)').prop('selected', true);
      $("body #pageSpkParse [name='modelName']").find('option:eq(0)').prop('selected', true);
      $("body #pageSpkParse [name='modelColorName']").find('option:eq(0)').prop('selected', true);
      $("body #pageSpkParse [name='downPayment']").find('option:eq(0)').prop('selected', true);
      $("body #pageSpkParse [name='tenor']").find('option:eq(0)').prop('selected', true);
      $("body #pageSpkParse [name='estimationReadyStock']").find('option:eq(0)').prop('selected', true);
      $("body #pageSpkParse [name='dayOfSurvey']").find('option:eq(0)').prop('selected', true);
      $("body #pageSpkParse [name='monthOfSurvey']").find('option:eq(0)').prop('selected', true);
      $("body #pageSpkParse [name='hourOfSurvey']").find('option:eq(0)').prop('selected', true);
      $("body #pageSpkParse [name='minuteOfSurvey']").find('option:eq(0)').prop('selected', true);
      $("body #pageSpkParse [name='dealerAdjust']").find('option:eq(0)').prop('selected', true);
      //$("body #pageSpkParse [name='customerProvince']").val($("[name='customerProvince'] option:eq(0)").val()); <- this script is work
      $("body #pageSpkParse .customerCityDisabled, body #pageSpkParse .customerDistrictDisabled, body #pageSpkParse .modelColorNameDisabled, body #pageSpkParse .downPaymentDisabled, body #pageSpkParse .tenorDisabled").nextAll("option").remove(); 
      $("[name='parseArrayResultHide']").val("");
    });

    $("body #pageSpkParseGform").on("click", "#refreshSpkParseGformData", function(e) 
    {
    
      location.reload();
    
    });

    $("#pageSpkParseGform").on("click", "#Create, #Update, #View", function() 
    {

      addHtmlClass();
      $("#ModalFullScreen .modal-body").html(loading); 

      var title    = ".modal-title";
      var button   = $(this).attr("id");
      var dataSend   = $(this).attr("dataSend");
      var dataAction = $(this).attr("dataAction");
      

      $.post("armys/spkParseGform/form.php", {id: dataSend, button: button}, function(response) 
      {
        
        $("#ModalFullScreen .modal-body").html(response);
        
      });

      if (button == "Create") 
      {

        $('#ModalFullScreen').modal({backdrop: 'static', keyboard: false});
        $(title).text("Create " + get_pages_title);

      } 
      else if (button == "View") 
      {

          $('#ModalFullScreen').modal({backdrop: 'static', keyboard: false});
          $(title).text("View " + get_pages_title);

      }
      else if (button == "Update") 
      {

        $('#ModalFullScreen').modal({backdrop: 'static', keyboard: false});
        $(title).text("Update " + get_pages_title);

      }

    });

    $("#pageSpkParseGform").on("click", "#Delete", function() 
    {

      addHtmlClass();

      var title      = ".modal-title";
      var button     = $(this).attr("id");
      var dataSend   = $(this).attr("dataSend");
      var dataAction = $(this).attr("dataAction");
      

      $.post("armys/spkParseGform/action.php", {id: dataSend, action: dataAction}, function(response) 
      {
        
        $("#modalAlert .show-alert").html(response);

          if ($("body #modalAlert .show-alert .alert-success").length == true) 
          {

            $("body #modalAlert .close").hide();
            
            setTimeout(function() 
            { 

              location.reload();

            }, 3000); 

          } 
          else 
          {

            $("body #modalAlert .close").show();

          } 
        
      });

      if (button == "Delete") 
      {

        $('#modalAlert').modal({backdrop: 'static', keyboard: false});
        $(title).text("Delete Data" + get_pages_title);
        $("body #modalAlert .close").hide();

      }

    });

    //submit spk
    $("html body #pageSpkParseGform").on("click", ".buttonSubmitSpk", function(e) 
    {

      $('#modalAlert').modal({backdrop: 'static', keyboard: false});

      var parseArrayResultHide  = $("[name='parseArrayResultHide']").val();
      var dataFromMenu          = $("[name='dataFromMenu']").val();
      var boothType             = $("[name='boothType']").val();
      var spkType               = $("[name='spkType']").val();
      var manPowerId            = $("[name='manPowerId']").val();
      var manPowerName          = $("[name='manPowerName']").val();
      var dealerCode            = $("[name='dealerCode']").val();
      var dealerName            = $("[name='dealerName']").val();

      var modelName             = $("[name='modelName']").val();
      var modelColor            = $("[name='modelColor']").val();

      var customerProvince      = $("[name='customerProvince']").val();
      var customerCity          = $("[name='customerCity']").val();
      var customerDistrict      = $("[name='customerDistrict']").val();

      var purchaseMethod        = $("[name='purchaseMethod']").val();
      var leasingName           = $("[name='leasingName']").val();
      var downPayment           = $("[name='downPayment']").val();
      var tenor                 = $("[name='tenor']").val();
      var installmentPayment    = $("[name='installmentPayment']").val();
      var customerAvailable     = $("[name='customerAvailable']").val();
      var action                = $("[name='action']").val();

      $.ajax({
        type: "POST",
        url: "armys/spkParseGform/action.php", 
        //dataType: "json",
        data: {action: action, parseArrayResultHide: parseArrayResultHide, dataFromMenu: dataFromMenu, boothType: boothType, spkType: spkType, manPowerId: manPowerId, manPowerName: manPowerName, dealerCode: dealerCode, dealerName: dealerName, modelName: modelName, modelColor: modelColor, customerProvince: customerProvince, customerCity: customerCity, customerDistrict: customerDistrict, purchaseMethod: purchaseMethod, leasingName: leasingName, downPayment: downPayment, tenor: tenor, installmentPayment: installmentPayment, customerAvailable: customerAvailable}, 
        success: function(response) 
        { 

          $("body #modalAlert .show-alert").html(response);

          if ($("body #modalAlert .show-alert .alert-success").length == true) 
          {

            //$("body #modalAlert .close").hide();

            $("body #modalAlert #buttonCreatePdfSendMail").removeAttr("disabled");
            
            // setTimeout(function() 
            // { 

            //   location.reload();

            // }, 3000); 

          } 
          else 
          {

            $("body #modalAlert .close").show();

          } 

        }
      });// $.post

    }); 
    //submit spk

    $("#pageSpkParseGform .dataTables").dataTable({

      //"paging": true,
      //"ordering": true,
      //"info": true,
      //"scrollCollapse": true,
      //"scrollX": true,
      //"scrollY": 500,
      //"fixedColumns": {
      //  leftColumns: 1
      //},
      "oLanguage": {
        "sEmptyTable": "No data available in table"
      },
      "iDisplayLength": 7,
      "aLengthMenu": [[7, 10, 25, 50, 100, -1], [7, 10, 25, 50, 100, "All"]]

    });

    //regex only numeric in down payment and tenor
    $("body #pageSpkParseGform").on("keyup", "[name='downPayment'], [name='tenor']", function() 
    {
  
      this.value = this.value.replace(/[^0-9]/g,'');
    
    });
    //regex only numeric in down payment and tenor


  })
// spk Parse gfrom


// spk parse dpack and gform in #ModalFullScreen

  $("html body #ModalFullScreen").on("change", "[name='customerProvince']", function() 
  {

    var province_name = $(this).find("option:selected").val();
      $.ajax({
        type: "POST",
        url: "armys/others/getCity.php",
        data: {province_name: province_name},
          success: function(response) 
          { 

            $("html body #ModalFullScreen .customerCityDisabled").nextAll("option").remove();  
            $("html body #ModalFullScreen .customerDistrictDisabled").nextAll("option").remove(); 
            $("html body #ModalFullScreen [name='customerCity']").append(response);

          }
      });

  });

  $("html body #ModalFullScreen").on("change", "[name='customerCity']", function() 
  {

    var city_name = $(this).find("option:selected").val();
      $.ajax({
        type: "POST",
        url: "armys/others/getDistrict.php",
        data: {city_name: city_name}, 
          success: function(response) 
          { 

            $("html body #ModalFullScreen .customerDistrictDisabled").nextAll("option").remove();  
            $("html body #ModalFullScreen [name='customerDistrict']").append(response);

          }
      });

  });

  // get dealer name form manpower id
  $("html body #ModalFullScreen").on("keyup", "[name='manPowerId']", function() 
  {

    var manPowerId = $(this).val();
      $.ajax({
        type: "POST",
        url: "armys/others/getDealerFromManPowerId.php",
        data: {manPowerId: manPowerId},
          success: function(response) 
          { 

            $("html body #ModalFullScreen [name='dealerName']").val(response);

          }
      });

  });

  //submit spk
  $("html body #ModalFullScreen").on("click", ".buttonSubmitSpk", function(e) 
  {

    e.preventDefault();

    $(".overlay-modal").removeClass("hidden");

    var dataFrom = $("html body #ModalFullScreen [name='dataFromMenu']").val();

    if (dataFrom == "ARRAY PARSE DPACK") 
    {
      var url = "armys/spkParseDpack/action.php"; 
    }
    else if (dataFrom == "ARRAY PARSE GFORM")
    {
      var url = "armys/spkParseGform/action.php"; 
    }

      $.post(url, $("#formCreateSpk").serializeArray(), function(response) 
      {

        $("body .loading").removeClass("loading");
        $("html body #ModalFullScreen .show-alert").html(response);
        $("body .hidden").removeClass("hidden");
        $("html .no-overflow").removeClass("no-overflow");

            if ($("html body #ModalFullScreen .show-alert .alert-success").length == true) 
            {

              setTimeout(function() 
              { 

                location.reload();

              }, 2000); 

            } 
            else 
            {

              setTimeout(function() 
              { 

                $("html body #ModalFullScreen .show-alert").empty(); 

              }, 5000); 

            } 


      });// $.post

    return false;

  }); 
  //submit spk

  $("html body #ModalFullScreen").on("change", "[name='purchaseMethod']", function() 
  {

    var purchaseMethod = $(this).find("option:selected").val();

    if (purchaseMethod == "CASH") 
    {

      $("html body #ModalFullScreen [name='leasingName'], html body #ModalFullScreen [name='downPayment'], html body #ModalFullScreen [name='tenor'], html body #ModalFullScreen [name='installmentPayment']").attr("disabled", "disabled");

    } 
    else
    {

      $("html body #ModalFullScreen [name='leasingName'], html body #ModalFullScreen [name='downPayment'], html body #ModalFullScreen [name='tenor'], html body #ModalFullScreen [name='installmentPayment']").removeAttr("disabled");
      $("html body #ModalFullScreen [name='downPayment'], html body #ModalFullScreen [name='tenor'], html body #ModalFullScreen [name='installmentPayment']").val("");

    }

  });

  $("html body #ModalFullScreen").on("change", "[name='modelName']", function() 
  {

    var modelName = $(this).find("option:selected").val();
      $.ajax({
        type: "POST",
        url: "armys/others/getModelColor.php",
        data: {modelName: modelName},
          success: function(response) 
          { 

            $("html body #ModalFullScreen [name='modelColor']").val($("html body #ModalFullScreen [name='modelColor'] option:first").val());
            $("html body #ModalFullScreen .modelColorDisabled").nextAll("option").remove();  
            $("html body #ModalFullScreen [name='modelColor']").append(response);

          }
      });

  });

  // close modal spk
  $("html body #ModalFullScreen").on("click", ".close", function() 
  {
    
    location.reload(); 

  });
  // close modal spk
// spk parse dpack and gform in #ModalFullScreen

// spk parse dpack and gform in #modalAlert
  $("html body #modalAlert").on("click", ".close", function() 
  {

    location.reload(); 

  });
// spk parse dpack and gform in #modalAlert

});