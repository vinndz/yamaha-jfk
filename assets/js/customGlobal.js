$(document).ready(function() {
// validate sign in form start
    $(".SignInForm").on("blur", "#email", function() {
      if ($("#email").val() == "") {
        $("#error_email").text("Can't leave empty");
      } else {
        $("#error_email").empty();
      }
    });

    $(".SignInForm").on("blur", "#password", function() {
      if ($("#password").val() == "") {
        $("#error_password").text("Can't leave empty");
      } else {
        $("#error_password").empty();
      }
    });
// validate sign in form end


// sign in - send data to verification.php start
    $(".SignInForm").on("click", "#buttonSignIn", function(e) {
      e.preventDefault();
      var url       = "public/auth/verification.php"; 
        $.post(url, $(".SignInForm #formSignIn").serializeArray() , function(response) {
          $(".show-alert").html(response);
          setTimeout(function() { $(".SignInForm .show-alert").empty(); }, 3000); 
        });// $.post
      return false;
    });
// sign in - send data to verification.php end


$("html body .dataTables").dataTable({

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

