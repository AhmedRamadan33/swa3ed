<p><a class="js-emaillink" href="www.something.com" style="background: #dfdfdf;
    padding: 4px 10px;
    border-radius: 12px;">{{URL::current()}}</a></p>

<p><button class="js-emailcopybtn">نسخ الرابط للمشاركة</button></p>


<title>Social Share Plugin Test</title>
<link href="https://www.jqueryscript.net/css/jquerysctipttop.css" rel="stylesheet" type="text/css">
<script type="text/javascript" src="https://code.jquery.com/jquery-1.12.4.min.js"></script>
<script type="text/javascript" src="https://www.jqueryscript.net/demo/Simple-Pop-Out-Social-Sharing-Plugin-With-jQuery/simple_social_share.js"></script>
<link rel="stylesheet" type="text/css" href="https://www.jqueryscript.net/demo/Simple-Pop-Out-Social-Sharing-Plugin-With-jQuery/simple_social_share.css">

<style>
body { background-color:#f7f7f7;}
</style>


<script>
    var copyEmailBtn = document.querySelector('.js-emailcopybtn');  
    copyEmailBtn.addEventListener('click', function(event) {  
    // Select the email link anchor text  
    var emailLink = document.querySelector('.js-emaillink');  
    var range = document.createRange();  
    range.selectNode(emailLink);  
    window.getSelection().addRange(range);  

    try {  
        // Now that we've selected the anchor text, execute the copy command  
        var successful = document.execCommand('copy');  
        var msg = successful ? 'successful' : 'unsuccessful';  
        console.log('Copy email command was ' + msg);  
    } catch(err) {  
        console.log('Oops, unable to copy');  
    }  

    // Remove the selections - NOTE: Should use
    // removeRange(range) when it is supported  
    window.getSelection().removeAllRanges();  
    });


</script>