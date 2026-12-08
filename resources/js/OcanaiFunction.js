//greyscale
    function desaturate(img) {
            var img2 = Pixastic.process(img, "desaturate");
            img2.onmouseover = function() {
                    Pixastic.revert(this);
            }
    }
//greyscale  
 function insert_newslatterleads(base){
     
              
    
         
            var mailid = trim(document.getElementById('var_newslatterleads').value);
//            alert(mailid);
            
            //var countryid =trim(document.getElementById('countryID').value);
           //alert(countryid);
           if(trim(document.getElementById('var_newslatterleads').value) == ''){          
//                alert('Please Enter email address.');
                jAlert("Please Enter email address.","","");
//                $('#var_newslatterleads').focus();
//                document.getElementById('var_newslatterleads').value ="";
//                document.getElementById('var_newslatterleads').focus();
                return false;
            }
            
            else {
                
                if(checkemail(mailid) == false){
//                    alert('Please enter a valid email id.');
                    jAlert("Please enter a valid email id.","","");
//                    document.getElementById('var_newslatterleads').focus();
//                    $('#var_newslatterleads').focus();
                    return false;
            
                }else{
                   
                    if(GetExistEmail(mailid,base) == false){
//                        alert('The email address you have entered is already subscribed for our newsletter. Please enter another email address.');
                        jAlert("The email address you have entered is already subscribed for our newsletter. Please enter another email address.","","");
//                        document.getElementById('var_newslatterleads').focus();
                        return false;
                    } else{
                        SetBackGround();
                        $.ajax({
                            type: "POST",
                            url: base+"/fronthome/sendMailtoNewsletterEmail",
                            data: "ajax=Y&var_newslatterleads="+mailid,
                            async: false,

                            success: function(result)
                            {
                                alert(result);
                                UnSetBackGround();
                                if(result==1){
//                                alert("Thank You for subscribing to our Newsletter.");
                                jAlert("Thank You for subscribing to our Newsletter.","","");
//                                        window.location.reload(true);
                                        $("#var_newslatterleads").val("");
                                    return false;
                                }else{
                                    
//                                alert("Error in send mail.");
                                jAlert("Error in send mail.","","");
                                          window.location.reload(true);
                                    return false;
                                }                                                                
                            }                      
                        });
                    }   
                }           
            }
             return false;
        }

    
      function GetExistEmail(email,base)
        {
       
            var eid = $("#eid").val();
            
            var exist;
            $.ajax({
                type: "POST",
                url: base+"/fronthome/check_email_address",
                data: {"ajax":"y","emailid":email},
                async: false,
                success: function(result)
                {
                    
                    if(result==1){
                        exist =  false;
                    }else{
                        exist =  true;
                    }
                
                }
            
            }); 
            return exist;
            
        }
        
function KeycheckOnlyNumeric(e)

    {

        var _dom = 0;

        _dom=document.all?3:(document.getElementById?1:(document.layers?2:0));

        if(document.all) e=window.event; 

        var ch='';

        var KeyID = '';

        if(_dom==2){                    

            if(e.which>0) ch='('+String.fromCharCode(e.which)+')';
            KeyID=e.which;
        }
        else
        {
            if(_dom==3){                   
                KeyID = (window.event) ? event.keyCode : e.which;
            }
            else {                      
                if(e.charCode>0) ch='('+String.fromCharCode(e.charCode)+')';
                KeyID=e.charCode;
            }
        }
        if((KeyID >= 65 && KeyID <= 90) || (KeyID >= 97 && KeyID <= 122) || (KeyID >= 33 && KeyID <= 39) || (KeyID >= 58 && KeyID <= 64) || (KeyID >= 91 && KeyID <= 96) || (KeyID >= 123 && KeyID <= 126))
        {
            return false;
        }
        return true;
    }        
    
    
    
//-------------------------------------------------------------------------------------------
