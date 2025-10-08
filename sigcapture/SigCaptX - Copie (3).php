<!--
/* ************************************************************************** */
  SigCaptX.php
   
  HTML/PHP form served up via Apache to SigCaptX which allows you to capture signatures and 
  saves them to a folder on the server
  
  Copyright © 2020 Wacom. All Rights Reserved.
  
  v1.0
  
/* ************************************************************************** */
-->
    <script src="./sigcapture/wgssSigCaptX.js"></script>
    <script src="./sigcapture/base64.js"></script>
    <script type="text/javascript">
    
function Exception(txt) {
  print("Exception: " + txt);
}
function print(txt) {
  console.log(txt);
}
      
var wgssSignatureSDK = null;
var sigObj = null;
var sigCtl = null;
var dynCapt = null;



function OnLoad(callback)
{
  print("CLEAR");
  $('#typeSignature').val(docType); // la variable docType provient de la page sur lequel le module est chargé (indique le nom de la signatures)
  restartSession(callback);
}

function restartSession(callback) 
{
  wgssSignatureSDK = null;
  sigObj = null;
  sigCtl = null;
  dynCapt = null;
  var imageBox = document.getElementById("imageBox");
  if(null != imageBox.firstChild)
  {
    imageBox.removeChild(imageBox.firstChild);
  }
  var timeout = setTimeout(timedDetect, 1500);
  // pass the starting service port  number as configured in the registry
  wgssSignatureSDK = new WacomGSS_SignatureSDK(onDetectRunning, 8000);
  
  function timedDetect() 
  {
    if (wgssSignatureSDK.running) 
    {
      print("Signature SDK Service detected.");
      start();
    } 
    else 
    {
      print("Signature SDK Service not detected.");
    }
  }
  
  
  function onDetectRunning()
  {
    if (wgssSignatureSDK.running) 
    {
      print("Signature SDK Service detected.");
      clearTimeout(timeout);
      start();
    }
    else 
    {
      print("Signature SDK Service not detected.");
    }
  }
  
  function start()
  {
    if (wgssSignatureSDK.running) 
    {
      sigCtl = new wgssSignatureSDK.SigCtl(onSigCtlConstructor);
    }
  }
  
  function onSigCtlConstructor(sigCtlV, status)
  {
    if(wgssSignatureSDK.ResponseStatus.OK == status)
    {
      // Set the license
      sigCtl.PutLicence("eyJhbGciOiJSUzUxMiIsInR5cCI6IkpXVCJ9.eyJpc3MiOiJMTVMiLCJleHAiOjE2MjI2OTg3NDAsImlhdCI6MTYxNDc0OTk0MCwic2VhdHMiOjAsInJpZ2h0cyI6WyJTSUdfU0RLX0NPUkUiLCJUT1VDSF9TSUdOQVRVUkVfRU5BQkxFRCIsIlNJR0NBUFRYX0FDQ0VTUyIsIlNJR19TREtfSVNPIiwiU0lHX1NES19FTkNSWVBUSU9OIl0sImRldmljZXMiOltdLCJ0eXBlIjoiZXZhbCIsImxpY19uYW1lIjoiV2Fjb21fSW5rX1NES19mb3Jfc2lnbmF0dXJlIiwid2Fjb21faWQiOiJjMjI1MjA1NjY3ZWY0NGUzYTkzZDFmYmNlYzVlYzdhMiIsImxpY191aWQiOiI4YWJjNmNiNi1mYjYzLTRmODQtYWJhYi01ODdmNWZiN2RmMDUiLCJhcHBzX3dpbmRvd3MiOltdLCJhcHBzX2lvcyI6W10sImFwcHNfYW5kcm9pZCI6W10sIm1hY2hpbmVfaWRzIjpbXX0.Y5eYCb62OPD_Pll8oT4eK1ltZbLdOgm3pAQLmbne-jDYvaq2W5uRdTvGdor7VBPKY1dXocEPT4rzTqWsomdrpQK2SoTVjJX1SlySv5LfAjDq0IdiH43SQyMl9MHvsMNSOvVPkDtWpuzP48lJf0kwQcTmuXAoYZAqp2gvenBjy-BA2nSafHgk6deFtAK_ABhnw8Pzm3RhnG0USdr1tUbsRWCumNOdP4450v3ADtVr9OnjOF7zgmi9j-gRwQf24HKqORp5tuBXv9hV6t1CZmnBBiBmmp1z-U25M2B8bb2eSj72OOMix4MLA2lWPAFulowIiHzg2i1bizevfr2QODgPrA", onSigCtlPutLicence);
    }
    else
    {
      print("SigCtl constructor error: " + status);
    }
  }

  function onSigCtlPutLicence(sigCtlV, status) {
    if (wgssSignatureSDK.ResponseStatus.OK == status) {
      dynCapt = new wgssSignatureSDK.DynamicCapture(onDynCaptConstructor);
    }
    else {
      print("SigCtl PutLicence error: " + status);
    }
  }


  function onDynCaptConstructor(dynCaptV, status)
  {
    if(wgssSignatureSDK.ResponseStatus.OK == status)
    {
      sigCtl.GetSignature(onGetSignature);
    }
    else
    {
      print("DynCapt constructor error: " + status);
    }
  }
  
  function onGetSignature(sigCtlV, sigObjV, status)
  {
    if(wgssSignatureSDK.ResponseStatus.OK == status)
    {
      sigObj = sigObjV;
      sigCtl.GetProperty("Component_FileVersion", onSigCtlGetProperty);
    }
    else
    {
      print("SigCapt GetSignature error: " + status);
    }
  }
  
  function onSigCtlGetProperty(sigCtlV, property, status)
  {
    if(wgssSignatureSDK.ResponseStatus.OK == status)
    {
      print("DLL: flSigCOM.dll  v" + property.text);
      dynCapt.GetProperty("Component_FileVersion", onDynCaptGetProperty);
    }
    else
    {
      print("SigCtl GetProperty error: " + status);
    }
  }
  
  function onDynCaptGetProperty(dynCaptV, property, status)
  {
    if(wgssSignatureSDK.ResponseStatus.OK == status)
    {
      print("DLL: flSigCapt.dll v" + property.text);
      print("Test application ready.");
      print("Press 'Capture' to capture a signature.");
	  
      if('function' === typeof callback)
      {
        callback();
      }
    }
    else
    {
      print("DynCapt GetProperty error: " + status);
    }
  }
}

function Capture()
{
  if(!wgssSignatureSDK.running || null == dynCapt)
  {
    print("Session error. Restarting the session.");
    restartSession(window.Capture);
    return;
  }
  
  // Get the signatory name and reason for signing from the input fields on the form
  // so they can be passed to the capture function as parameters
		  
  //print("Who: " + fullname + ".  Why: " + reason);
  
  dynCapt.Capture(sigCtl, fullname, reason, null, null, onDynCaptCapture);

  function onDynCaptCapture(dynCaptV, SigObjV, status)
  {
    if(wgssSignatureSDK.ResponseStatus.INVALID_SESSION == status)
    {
      print("Error: invalid session. Restarting the session.");
      restartSession(window.Capture);
    }
    else
    {
      if(wgssSignatureSDK.DynamicCaptureResult.DynCaptOK != status)
      {
        print("Capture returned: " + status);
      }
      switch( status ) 
      {
          case wgssSignatureSDK.DynamicCaptureResult.DynCaptOK:
          sigObj = SigObjV;
          print("Signature captured successfully");
		  
		  // Now generate a bitmap so the signature can be displayed as an image on the form
          var flags = wgssSignatureSDK.RBFlags.RenderOutputPicture |
                      wgssSignatureSDK.RBFlags.RenderColor24BPP;
          var imageBox = document.getElementById("imageBox");
		  // Call RenderBitmap so we can capture the signature image and get the sigText value
          sigObj.RenderBitmap("bmp", imageBox.clientWidth, imageBox.clientHeight, 0.7, 0x00000000, 0x00FFFFFF, flags, 0, 0, onRenderBitmap);
          break;
        case wgssSignatureSDK.DynamicCaptureResult.DynCaptCancel:
          print("Signature capture cancelled");
          break;
        case wgssSignatureSDK.DynamicCaptureResult.DynCaptPadError:
          print("No capture service available");
          break;
        case wgssSignatureSDK.DynamicCaptureResult.DynCaptError:
          print("Tablet Error");
          break;
        case wgssSignatureSDK.DynamicCaptureResult.DynCaptIntegrityKeyInvalid:
          print("The integrity key parameter is invalid (obsolete)");
          break;
        case wgssSignatureSDK.DynamicCaptureResult.DynCaptNotLicensed:
          print("No valid Signature Capture licence found");
          break;
        case wgssSignatureSDK.DynamicCaptureResult.DynCaptAbort:
          print("Error - unable to parse document contents");
          break;
        default: 
          print("Capture Error " + status);
          break;
      }
      $.ajax({ url : './sigcapture/showLogo.php'});
    }
  }
  
  function onRenderBitmap(sigObjV, bmpObj, status) 
  {
    if(wgssSignatureSDK.ResponseStatus.OK == status) 
    {
	  // Display the image on the HTML form
      var imageBox = document.getElementById("imageBox");
      if(null == imageBox.firstChild)
      {
        imageBox.appendChild(bmpObj.image);
      }
      else
      {
        imageBox.replaceChild(bmpObj.image, imageBox.firstChild);
      }
	  // Now get the sigText value of the signature object
	  sigObjV.GetSigText(onGetSigText);
    } 
    else 
    {
      print("Signature Render Bitmap error: " + status);
    }
  }
  
  /* This function takes the SigText value returned by the callback and places it in the txtSigtext element on the form */
  function onGetSigText(sigObjV, text, status) 
  {
	if(wgssSignatureSDK.ResponseStatus.OK == status)
    {
	  //print("Getting sigtext from hidden field");
	  // First put the SigText into a hidden input field so it can be posted to PHP
	  var txtSigtext = document.getElementById("Sigtext");
	  txtSigtext.value = text;
	  
	  // Now get the model of the tablet from the AdditionalData and assign that to an input field as well
	  sigObjV.GetExtraData("AdditionalData", onGetExtraData);
	}
	else
	{
		print("Signature GetSigText error: " + status);
	}
  }
    
  // Callback function for retrieving the additional data from the sigObj
  function onGetExtraData(sigObjV, extraData, status)
  {
    if(wgssSignatureSDK.ResponseStatus.OK == status)
    {
      // Having retrieved the additional data we just want the section that gives the tablet details
	  sigObj.GetAdditionalData(26, onGetAdditionalData);
	}
  }
  
  // Callback function for handling the tablet information from the additional details
  function onGetAdditionalData(sigObjV, tabletInfo, status)
  {
    if(wgssSignatureSDK.ResponseStatus.OK == status)
    {
	  // Let's set the tablet details to a default value of "Unknown" just in case
	  var tabletID2 = "Unknown";
	  if (tabletInfo.length > 0)
	  {
		  //print("Tablet Info: " + tabletInfo);
		  // If the tablet info contains a semi-colon then split the string up into separate elements
		  // and extract the STU model number
		  var pos = tabletInfo.indexOf(";");
		  if (pos > 0)
		  {
			  var infoArray = tabletInfo.split(";");
			  var tabletID = infoArray[1];
			  var len = tabletID.length;
			  // Remove leading and trailing single quotes
			  tabletID2 = tabletID.slice(1,len-1);
		  }
		  else
		  {
			  tabletID2 = tabletInfo;
		  }
	  }
	  
	  // If the signing device is a DTU then the tablet info will just be "Wacom Tablet" which isn't very helpful
	  // so in this case check to see if the user has entered the model number on the form - if so then use that instead
	  if (tabletID2.toLowerCase() == "wacom tablet")
	  {
		var userTablet = document.getElementById("Tablet").value;
		if (userTablet.length > 0)
		{
			tabletID2 = userTablet;
		}
	  }
	  
	  var txtTablet = document.getElementById("Tablet");
	  txtTablet.value = tabletID2;		
	  //  Now submit the form so that the information gets passed through to PHP and MySQL
	  document.getElementById('submitId').click();
	}
	else
	{
	   print("GetAdditionalData failed with status: " + status);
	}
  }
}

// This function displays general information about the signature currently displayed at the top of the form
function DisplaySignatureDetails()
{
  if(!wgssSignatureSDK.running || null == sigObj)
  {
    print("Session error. Restarting the session." );
    restartSession(window.DisplaySignatureDetails);
    return;
  }
  sigObj.GetIsCaptured(onGetIsCaptured);
  
  function onGetIsCaptured(sigObj, isCaptured, status)
  {
    if(wgssSignatureSDK.ResponseStatus.OK == status) 
    {
      if(!isCaptured)
      {
        print("No signature has been captured yet." );
        return;
      }
      sigObj.GetWho(onGetWho);
    }
    else 
    {
      print("Signature GetWho error: " + status);
      if(wgssSignatureSDK.ResponseStatus.INVALID_SESSION == status)
      {
        print("Session error. Restarting the session.");
        restartSession(window.DisplaySignatureDetails);
      }
    }
  }
  
  function onGetWho(sigObjV, who, status) 
  {
    if(wgssSignatureSDK.ResponseStatus.OK == status) 
    {
      print("  Name:   " + who);
      var tz = wgssSignatureSDK.TimeZone.TimeLocal;
      sigObj.GetWhen(tz, onGetWhen);
    } 
    else 
    {
      print("Signature GetWho error: " + status);
    }
  }
  
  function onGetWhen(sigObjV, when, status) 
  {
    if(wgssSignatureSDK.ResponseStatus.OK == status) 
    {
      print("  Date:   " + when.toString() );
      sigObj.GetWhy(onGetWhy);
    } 
    else 
    {
      print("Signature GetWhen error: " + status);
    }
  }
  
  function onGetWhy(sigObjV, why, status) 
  {
    if(wgssSignatureSDK.ResponseStatus.OK == status) 
    {
      print("  Reason: " + why);
    } 
    else 
    {
      print("Signature GetWhy error: " + status);
    }
  }
  
}

function AboutBox()
{
  if(!wgssSignatureSDK.running || null == sigCtl)
  {
    print("Session error. Restarting the session.");
    restartSession(window.AboutBox);
    return;
  }
  sigCtl.AboutBox(onAboutBox);
  function onAboutBox(sigCtlV, status) 
  {
    if(wgssSignatureSDK.ResponseStatus.OK != status) 
    {
      print("AboutBox error: " + status);
      if(wgssSignatureSDK.ResponseStatus.INVALID_SESSION == status)
      {
        print("Session error. Restarting the session.");
        restartSession(window.AboutBox);
      }
    }
  }
}
    </script>
  <body onload="OnLoad()">

	<form method="post" id="signatureForm"> 
    <div class="card border-danger w-50">
      <div class="card-header text-center " style="background-color: rgb(247 200 200)">
        <h4>Signature</h4>
      </div>
  		<input id="Tablet" name="Tablet" type="text" hidden>
  	  <input type="submit" id="submitId" name="submit" hidden />
  	  <input id="Sigtext" name="Sigtext" type="text" value="" hidden>
      <input id="typeSignature" name="docType" type="text" value ="" hidden />

      <div class="card-body " style="background-color: rgb(247 220 220)">
        <center class="pb-2">
          Démarrez le module en cliquant sur "Capture". 
        </center>
        <center>
          <div id="imageBox" class="boxed" style="height:35mm;width:60mm; border:1px solid #d3d3d3; background-color: white"></div>
        </center>
      </div>
      <div class="card-footer text-right"  style="background-color: rgb(247 200 200)">
        <input type="button" class="btn btn-danger" value="Capture" onclick="Capture()" title="Starts signature capture" />
      </div>
    </div>
		  
  </form>
	
    <script>

	  $(document).ready(function() {
	  
		 $('#signatureForm').submit(function (e) {
			  e.preventDefault();
			  
			  var formData = $(this).serialize();
			  
			  $.ajax({
					type:  "POST",
					url: "./sigcapture/savesig.php",
					cache: false,
					data: formData,
					success: function(data){
						//print("Data: " + data);
						if (data == '1')
						{
							print("Signature saved successfully to server");
              pageDependantFunction();
						}
						else
						{
							print("Failed to save signature to server - see error message below.");
							print(data);
							var errorMsg = jQuery(data).text();
							print (errorMsg);
						}
					},
					error: function(x,e) {
						if (x.status == 0) {
							print("You are offline");
						}
						else if (x.status == 404) {
							print("URL not found");
						}
						else
						{
							print ("Error code: " + x.responseText);
						}
					}
			  });
			  
		  });
	  });	 
	  </script>
  </body>
