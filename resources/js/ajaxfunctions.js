function SetBackGround(){var divHeight=screen.height;var divWidth=screen.width;$("#dvprocessing").css({"position":'fixed',"width":"100%","height":"100%","z-index":"999999"});$("#dvprocessing").show();}
function UnSetBackGround(){$("#dvprocessing").hide();}
function SetPagingBackGround(){var divHeight=screen.height;var divWidth=screen.width;$("#pagingprocessing").css({"width":"100%","height":"100%","z-index":"999999"});$("#pagingprocessing").show();}
function UnSetPagingBackGround(){$("#pagingprocessing").hide();}
function refinesearch()
{var listingurl='';var actionurl='';var countryid=$('#fk_country').val();var serviceid=$('#fk_service').val();var catid=$('#fk_category').val();var order=$('#fk_order').val();var page=$('#currentpagenumber').val();var client_alias=$('#client_alias').val();if(countryid!='0')
{listingurl=listingurl+countryid+'/';}
if(serviceid!='0')
{listingurl=listingurl+serviceid+'/';}
if(catid!='0')
{listingurl=listingurl+catid+'/';}
if(order!='0')
{listingurl=listingurl+order+'/';}
actionurl=listingurl;actionurl=actionurl.slice(0,actionurl.length-1);$.ajax({type:"post",url:SITE_CCODE_URL+"/"+client_alias+"/"+encodeURI(actionurl),data:"action=ajax",async:true,start:SetBackGround(),success:function(result)
{$("#ClientsData").html(result);next_data_cache=false;next_data_url='';if(parseInt($("#totalpages").val())>1)
{next_data_url=SITE_CCODE_URL+"/"+client_alias+"/"+encodeURI(actionurl)+"/page_2";}
UnSetBackGround();history.replaceState(null,null,$('.listitempage').attr("data-url"));load_tooltipser();return false;}});}
function refinesearch_portfolio(id,alias)
{var listingurl='';var actionurl='';var catid=id;var portfolio_alias=$('#portfolio_alias').val();if(catid!='')
{listingurl=listingurl+'catid-'+catid+'/';}
actionurl=listingurl;actionurl=actionurl.slice(0,actionurl.length-1);$.ajax({type:"post",url:SITE_CCODE_URL+"/"+portfolio_alias+"/"+encodeURI(actionurl),data:"action=ajax",async:true,start:SetBackGround(),success:function(result)
{$("#PortfolioData").html(result);next_data_cache=false;next_data_url='';if(parseInt($("#totalpages").val())>1)
{next_data_url=SITE_CCODE_URL+"/"+portfolio_alias+"/"+encodeURI(actionurl)+"/page_2";}
UnSetBackGround();history.replaceState(null,null,$('.listitempage').attr("data-url"));return false;}});}
function request_proposal_popup()
{var var_hight=426;var var_width=536;$('#popupContact').load(SITE_CCODE_URL+"/requestaproposal/load_request_proposal/set_cookie",after_load_complete(var_hight,var_width));}
function refreshcaptcha(base)
{$.ajax({type:"GET",url:base+"contactus/refershcaptcha",async:false,success:function(data)
{newdata=data.split("#");var src=newdata[0];$('#cpImgDiv').html('');$('#cpImgDiv').html(newdata[0]);$("#captchaImage img").attr('src',$('#cpImgDiv img').attr('src'));$("#h_code").val(newdata[1]);}});}
function checkemail(str)
{var re=/^(([^<>()[\]\\.,;:\s@\"]+(\.[^<>()[\]\\.,;:\s@\"]+)*)|(\".+\"))@((\[[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}\])|(([a-zA-Z\-0-9]+\.)+[a-zA-Z]{2,}))$/;return re.test(str);}
function trim(str,chars){return ltrim(rtrim(str,chars),chars);}
function ltrim(str,chars){chars=chars||"\\s";return str.replace(new RegExp("^["+chars+"]+","g"),"");}
function rtrim(str,chars){chars=chars||"\\s";return str.replace(new RegExp("["+chars+"]+$","g"),"");}