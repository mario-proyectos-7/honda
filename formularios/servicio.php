<?php
$archivoJson = __DIR__ . '/../datos/catalogo.json';
$autos = [];

if (file_exists($archivoJson)) {
    $contenido = file_get_contents($archivoJson);
    $autos = json_decode($contenido, true) ?? [];
} else {
    echo "<p>Error: Archivo JSON no encontrado.</p>";
}
?>
<script src="https://cdnjs.cloudflare.com/ajax/libs/punycode/1.4.1/punycode.min.js"></script>

<script src="https://cdn.jotfor.ms/js/vendor/jquery-1.8.0.min.js?v=3.3.16004" type="text/javascript"></script>

<script src="https://cdn.jotfor.ms/js/vendor/maskedinput.min.js?v=3.3.16004" type="text/javascript"></script>

<script src="https://cdn.jotfor.ms/js/vendor/jquery.maskedinput.min.js?v=3.3.16004" type="text/javascript"></script>

<script src="https://cdn.jotfor.ms/static/prototype.forms.js" type="text/javascript"></script>

<script src="https://cdn.jotfor.ms/static/jotform.forms.js?3.3.16004" type="text/javascript"></script>

<script type="text/javascript">

	JotForm.setConditions([{"action":[{"id":"action_0_1583508485735","redirect":"https:\u002F\u002Fwww.grupofame.com\u002Finicio\u002F","isError":false}],"id":"1583428993105","index":"39","link":"Any","priority":"39","terms":[{"id":"term_0_1583508485735","field":"15","operator":"contains","value":"Grupo FAME","isError":false}],"type":"url"},{"action":[{"id":"action_0_1583508484233","redirect":"https:\u002F\u002Fwww.famemonarcadf.com\u002F","isError":false}],"id":"1583508484233","index":"40","link":"Any","priority":"40","terms":[{"id":"term_0_1583508484233","field":"15","operator":"contains","value":"Honda Monarca DF","isError":false}],"type":"url"},{"action":[{"id":"action_0_1583448489322","redirect":"https:\u002F\u002Fwww.hondaaltozano.com\u002F","isError":false}],"id":"1583448229247","index":"41","link":"Any","priority":"41","terms":[{"id":"term_0_1583448489322","field":"15","operator":"contains","value":"Honda Altozano","isError":false}],"type":"url"},{"action":[{"id":"action_0_1583448448102","redirect":"https:\u002F\u002FfameConstituyentes.com.mx\u002FInventarioAutosNuevos\u002FFIAT\u002F","isError":false}],"id":"1583448227812","index":"42","link":"Any","priority":"42","terms":[{"id":"term_0_1583448448102","field":"15","operator":"contains","value":"Fiat Constituyentes","isError":false}],"type":"url"},{"action":[{"id":"action_0_1583448444919","redirect":"https:\u002F\u002FfameConstituyentes.com.mx\u002F","isError":false}],"id":"1583448444919","index":"43","link":"Any","priority":"43","terms":[{"id":"term_0_1583448444919","field":"15","operator":"contains","value":"Chrysler Constituyentes","isError":false}],"type":"url"},{"action":[{"id":"action_0_1583448301429","redirect":"https:\u002F\u002Fwww.fameConstituyentes.com\u002F","isError":false}],"id":"1583448226441","index":"44","link":"Any","priority":"44","terms":[{"id":"term_0_1583448301429","field":"15","operator":"contains","value":"Chevrolet Sahuayo ","isError":false}],"type":"url"},{"action":[{"id":"action_0_1583448271822","redirect":"https:\u002F\u002Fwww.fameseminuevos.com\u002Findex.php\u002Fagencia\u002Fagencia\u002F1","isError":false}],"id":"1583448225203","index":"45","link":"Any","priority":"45","terms":[{"id":"term_0_1583448271822","field":"15","operator":"contains","value":"Seminuevos","isError":false}],"type":"url"},{"action":[{"id":"action_0_1583448255228","redirect":"https:\u002F\u002Fwww.motorradConstituyentes.com\u002F","isError":false}],"id":"1583448224029","index":"46","link":"Any","priority":"46","terms":[{"id":"term_0_1583448255228","field":"15","operator":"contains","value":"Motorrad","isError":false}],"type":"url"},{"action":[{"id":"action_0_1583448235055","redirect":"https:\u002F\u002Fwww.hondasanjuandelrio.com\u002F","isError":false}],"id":"1583448222937","index":"47","link":"Any","priority":"47","terms":[{"id":"term_0_1583448235055","field":"15","operator":"contains","value":"Honda San Juan del Rio","isError":false}],"type":"url"},{"action":[{"id":"action_0_1583448221730","redirect":"https:\u002F\u002Fvw-fame.com.mx\u002FSeminuevos\u002F","isError":false}],"id":"1583448221730","index":"48","link":"Any","priority":"48","terms":[{"id":"term_0_1583448221730","field":"15","operator":"contains","value":"Daswelt","isError":false}],"type":"url"},{"action":[{"id":"action_0_1583448086205","redirect":"http:\u002F\u002Fwww.Constituyentes.mini.com.mx\u002Fes_MX\u002Fhome.html","isError":false}],"id":"1583448086205","index":"49","link":"Any","priority":"49","terms":[{"id":"term_0_1583448086205","field":"15","operator":"contains","value":"MINI Talisman","isError":false}],"type":"url"},{"action":[{"id":"action_0_1583447784924","redirect":"https:\u002F\u002Fwww.bmw.com.mx\u002Ftalisman-automotriz?fbclid=IwAR1vcWMr_TQH_iINMwusPF4LUeADnjgggJulZl34A8TeRJbzO6irURWbkX0","isError":false}],"id":"1583447749125","index":"50","link":"Any","priority":"50","terms":[{"id":"term_0_1583447784924","field":"15","operator":"contains","value":"BMW Talisman","isError":false}],"type":"url"},{"action":[{"id":"action_0_1583447746716","redirect":"https:\u002F\u002Fwww.chevroletapatzingan.com\u002F","isError":false}],"id":"1583447746716","index":"51","link":"Any","priority":"51","terms":[{"id":"term_0_1583447746716","field":"15","operator":"contains","value":"Chevrolet Apatzingan","isError":false}],"type":"url"},{"action":[{"id":"action_0_1583447621652","redirect":"https:\u002F\u002Fwww.hdu.com.mx\u002F","isError":false}],"id":"1583447588429","index":"52","link":"Any","priority":"52","terms":[{"id":"term_0_1583447621652","field":"15","operator":"contains","value":"Honda Constituyentes","isError":false}],"type":"url"},{"action":[{"id":"action_0_1583447644804","redirect":"https:\u002F\u002Fmitsubishi-Constituyentes.mx\u002F","isError":false}],"id":"1583447587036","index":"53","link":"Any","priority":"53","terms":[{"id":"term_0_1583447644804","field":"15","operator":"contains","value":"Mitsubishi Constituyentes","isError":false}],"type":"url"},{"action":[{"id":"action_0_1583447677662","redirect":"https:\u002F\u002Fvw-fame.com.mx\u002F","isError":false}],"id":"1583447585602","index":"54","link":"Any","priority":"54","terms":[{"id":"term_0_1583447677662","field":"15","operator":"contains","value":"Volkswagen","isError":false}],"type":"url"},{"action":[{"id":"action_0_1583447701417","redirect":"https:\u002F\u002Fwww.hondamanantiales.com\u002F","isError":false}],"id":"1583447584418","index":"55","link":"Any","priority":"55","terms":[{"id":"term_0_1583447701417","field":"15","operator":"contains","value":"Honda Manantiales","isError":false}],"type":"url"},{"action":[{"id":"action_0_1583447583090","redirect":"https:\u002F\u002Fwww.famecupatitzio.com\u002F","isError":false}],"id":"1583447583090","index":"56","link":"Any","priority":"56","terms":[{"id":"term_0_1583447583090","field":"15","operator":"contains","value":"Chevrolet Constituyentes","isError":false}],"type":"url"},{"action":[{"id":"action_0_1583447145897","redirect":"https:\u002F\u002Fwww.famemarquesa.com\u002F","isError":false}],"id":"1583447125359","index":"57","link":"Any","priority":"57","terms":[{"id":"term_0_1583447145897","field":"15","operator":"contains","value":"Honda Marquesa","isError":false}],"type":"url"},{"action":[{"id":"action_0_1583447158492","redirect":"https:\u002F\u002Fwww.famevalladolid.com\u002F","isError":false}],"id":"1583447123845","index":"58","link":"Any","priority":"58","terms":[{"id":"term_0_1583447158492","field":"15","operator":"contains","value":"Toyota Valladolid","isError":false}],"type":"url"},{"action":[{"id":"action_0_1583447322422","redirect":"https:\u002F\u002Fwww.famemanantiales.com\u002F","isError":false}],"id":"1583447122092","index":"59","link":"Any","priority":"59","terms":[{"id":"term_0_1583447322422","field":"15","operator":"contains","value":"Cadillac Constituyentes","isError":false}],"type":"url"},{"action":[{"id":"action_0_1583447321081","redirect":"https:\u002F\u002Fwww.famemanantiales.com\u002F","isError":false}],"id":"1583447321081","index":"60","link":"Any","priority":"60","terms":[{"id":"term_0_1583447321081","field":"15","operator":"contains","value":"GMC","isError":false}],"type":"url"},{"action":[{"id":"action_0_1583447120190","redirect":"http:\u002F\u002Fwww.audicenterConstituyentes.com.mx\u002Fes.html","isError":false}],"id":"1583447120189","index":"61","link":"Any","priority":"61","terms":[{"id":"term_0_1583447120190","field":"15","operator":"contains","value":"Audi Constituyentes","isError":false}],"type":"url"},{"action":[{"id":"action_0_1583446994100","redirect":"https:\u002F\u002Fwww.nissanaltozano.com.mx\u002F","isError":false}],"id":"1583446994100","index":"62","link":"Any","priority":"62","terms":[{"id":"term_0_1583446994100","field":"15","operator":"contains","value":"Nissan Altozano","isError":false}],"type":"url"},{"action":[{"id":"action_0_1583446941139","redirect":"https:\u002F\u002Fdealers.kia.com\u002Fmx\u002Fmilcumbres\u002Fmain.html","isError":false}],"id":"1583446853571","index":"63","link":"Any","priority":"63","terms":[{"id":"term_0_1583446941139","field":"15","operator":"contains","value":"KIA Mil Cumbres","isError":false}],"type":"url"},{"action":[{"id":"action_0_1583446922371","redirect":"https:\u002F\u002Fwww.famecamiones.com\u002F","isError":false}],"id":"1583446852262","index":"64","link":"Any","priority":"64","terms":[{"id":"term_0_1583446922371","field":"15","operator":"contains","value":"Isuzu Camiones","isError":false}],"type":"url"},{"action":[{"id":"action_0_1583446900746","redirect":"https:\u002F\u002Fwww.fameConstituyentes.com\u002F","isError":false}],"id":"1583446850922","index":"65","link":"Any","priority":"65","terms":[{"id":"term_0_1583446900746","field":"15","operator":"contains","value":"Honda Constituyentes","isError":false}],"type":"url"},{"action":[{"id":"action_0_1583446871577","redirect":"https:\u002F\u002Fwww.famelazarocardenas.com\u002F","isError":false}],"id":"1583446849487","index":"66","link":"Any","priority":"66","terms":[{"id":"term_0_1583446871577","field":"15","operator":"contains","value":"Chevrolet Constituyentes","isError":false}],"type":"url"},{"action":[{"id":"action_0_1583446841675","redirect":"https:\u002F\u002Fwww.famemonarca.com\u002F","isError":false}],"id":"1583446841675","index":"67","link":"Any","priority":"67","terms":[{"id":"term_0_1583446841675","field":"15","operator":"contains","value":"Honda Monarca Constituyentes","isError":false}],"type":"url"},{"action":[{"id":"action_0_1583446709694","redirect":"https:\u002F\u002Fdealers.kia.com\u002Fmx\u002Fpedregal\u002Fmain.html","isError":false}],"id":"1583446683541","index":"68","link":"Any","priority":"68","terms":[{"id":"term_0_1583446709694","field":"15","operator":"contains","value":"KIA Pedregal","isError":false}],"type":"url"},{"action":[{"id":"action_0_1583446751911","redirect":"https:\u002F\u002Fwww.toyotaConstituyentes.com\u002F","isError":false}],"id":"1583446682116","index":"69","link":"Any","priority":"69","terms":[{"id":"term_0_1583446751911","field":"15","operator":"contains","value":"Toyota Constituyentes","isError":false}],"type":"url"},{"action":[{"id":"action_0_1583446768284","redirect":"https:\u002F\u002Fdealers.kia.com\u002Fmx\u002Fparicutin\u002Fmain.html","isError":false}],"id":"1583446680766","index":"70","link":"Any","priority":"70","terms":[{"id":"term_0_1583446768284","field":"15","operator":"contains","value":"KIA Paricutin","isError":false}],"type":"url"},{"action":[{"id":"action_0_1583446674325","redirect":"https:\u002F\u002Fwww.famechevrolet.com.mx\u002F","isError":false}],"id":"1583446674325","index":"71","link":"Any","priority":"71","terms":[{"id":"term_0_1583446674325","field":"15","operator":"contains","value":"Chevrolet Constituyentes","isError":false}],"type":"url"},{"action":[{"id":"action_0_1583446252213","redirect":"https:\u002F\u002Fmedina-automotriz.com.mx\u002FFIAT\u002F","isError":false}],"id":"1583446123191","index":"72","link":"Any","priority":"72","terms":[{"id":"term_0_1583446252213","field":"15","operator":"contains","value":"Chrysler Constituyentes","isError":false}],"type":"url"},{"action":[{"id":"action_0_1583446325647","redirect":"https:\u002F\u002Fdealers.kia.com\u002Fmx\u002Fduero\u002Fmain.html","isError":false}],"id":"1583446275822","index":"73","link":"Any","priority":"73","terms":[{"id":"term_0_1583446325647","field":"15","operator":"contains","value":"KIA del Duero","isError":false}],"type":"url"},{"action":[{"id":"action_0_1583446250402","redirect":"https:\u002F\u002Fmedina-automotriz.com.mx\u002FFIAT\u002F","isError":false}],"id":"1583446250402","index":"74","link":"Any","priority":"74","terms":[{"id":"term_0_1583446250402","field":"15","operator":"contains","value":"Fiat Constituyentes","isError":false}],"type":"url"},{"action":[{"id":"action_0_1583446373588","redirect":"https:\u002F\u002Fmitsubishi-Constituyentes.mx\u002F","isError":false}],"id":"1583446318536","index":"75","link":"Any","priority":"75","terms":[{"id":"term_0_1583446373588","field":"15","operator":"contains","value":"Mitsubishi Constituyentes","isError":false}],"type":"url"},{"action":[{"id":"action_0_1583446437446","redirect":"https:\u002F\u002Fwww.fameperisur.com\u002F","isError":false}],"id":"1583446371485","index":"76","link":"Any","priority":"76","terms":[{"id":"term_0_1583446437446","field":"15","operator":"contains","value":"Toyota Perisur","isError":false}],"type":"url"},{"action":[{"id":"action_0_1583446278784","redirect":"https:\u002F\u002Fwww.hondaatizapan.com\u002F","isError":false}],"id":"1583446187429","index":"77","link":"Any","priority":"77","terms":[{"id":"term_0_1583446278784","field":"15","operator":"contains","value":"Honda atizapan","isError":false}],"type":"url"},{"action":[{"id":"action_0_1583446434242","redirect":"https:\u002F\u002Fwww.nissanacueducto.com.mx\u002F","isError":false}],"id":"1583446434242","index":"78","link":"Any","priority":"78","terms":[{"id":"term_0_1583446434242","field":"15","operator":"contains","value":"Nissan Acueducto","isError":false}],"type":"url"},{"action":[{"id":"action_0_1583446632958","redirect":"https:\u002F\u002Fwww.fameConstituyentes.com\u002F","isError":false}],"id":"1583446630874","index":"79","link":"Any","priority":"79","terms":[{"id":"term_0_1583446632958","field":"15","operator":"contains","value":"Chevrolet Constituyentes","isError":false}],"type":"url"}]);

	JotForm.init(function(){

		if (window.JotForm && JotForm.accessible) $('input_13').setAttribute('tabindex',0);

		JotForm.setInputTextMasking( 'input_13', '##########' );

		if (window.JotForm && JotForm.accessible) $('input_8').setAttribute('tabindex',0);

		if (window.JotForm && JotForm.accessible) $('input_23').setAttribute('tabindex',0);

		if (window.JotForm && JotForm.accessible) $('input_24').setAttribute('tabindex',0);

		JotForm.newDefaultTheme = false;

		JotForm.alterTexts({"alphabetic":"This field can only contain letters","alphanumeric":"This field can only contain letters and numbers.","ccDonationMinLimitError":"Minimum amount is {minAmount} {currency}","ccInvalidCVC":"CVC number is invalid.","ccInvalidExpireDate":"Expire date is invalid.","ccInvalidNumber":"Credit Card Number is invalid.","ccMissingDetails":"Please fill up the Credit Card details.","ccMissingDonation":"Please enter numeric values for donation amount.","ccMissingProduct":"Please select at least one product.","characterLimitError":"Too many Characters.  The limit is","characterMinLimitError":"Too few characters. The minimum is","confirmClearForm":"Are you sure you want to clear the form?","confirmEmail":"E-mail does not match","currency":"This field can only contain currency values.","cyrillic":"This field can only contain cyrillic characters","dateInvalid":"This date is not valid. The date format is {format}","dateInvalidSeparate":"This date is not valid. Enter a valid {element}.","dateLimited":"This date is unavailable.","disallowDecimals":"Please enter a whole number.","email":"Enter a valid e-mail address","fillMask":"Field value must fill mask.","freeEmailError":"Free email accounts are not allowed","generalError":"There are errors on the form. Please fix them before continuing.","generalPageError":"There are errors on this page. Please fix them before continuing.","gradingScoreError":"Score total should only be less than or equal to","incompleteFields":"There are incomplete required fields. Please complete them.","inputCarretErrorA":"Input should not be less than the minimum value:","inputCarretErrorB":"Input should not be greater than the maximum value:","lessThan":"Your score should be less than or equal to","maxDigitsError":"The maximum digits allowed is","maxSelectionsError":"The maximum number of selections allowed is ","minSelectionsError":"The minimum required number of selections is ","multipleFileUploads_emptyError":"{file} is empty, please select files again without it.","multipleFileUploads_fileLimitError":"Only {fileLimit} file uploads allowed.","multipleFileUploads_minSizeError":"{file} is too small, minimum file size is {minSizeLimit}.","multipleFileUploads_onLeave":"The files are being uploaded, if you leave now the upload will be cancelled.","multipleFileUploads_sizeError":"{file} is too large, maximum file size is {sizeLimit}.","multipleFileUploads_typeError":"{file} has invalid extension. Only {extensions} are allowed.","nextButtonText":"Next","numeric":"El número capturado está incompleto o incorrecto. Por favor verifica para continuar","pastDatesDisallowed":"Date must not be in the past.","pleaseWait":"Please wait...","prevButtonText":"Previous","progressMiddleText":"of","required":"This field is required.","requireEveryCell":"Every cell is required.","requireEveryRow":"Every row is required.","requireOne":"At least one field required.","reviewBackText":"Back to Form","reviewSubmitText":"Review and Submit","seeAllText":"See All","submissionLimit":"Sorry! Only one entry is allowed.  Multiple submissions are disabled for this form.","submitButtonText":"Submit","uploadExtensions":"You can only upload following files:","uploadFilesize":"File size cannot be bigger than:","uploadFilesizemin":"File size cannot be smaller than:","url":"This field can only contain a valid URL","wordLimitError":"Too many words. The limit is","wordMinLimitError":"Too few words.  The minimum is"});

		JotForm.clearFieldOnHide="disable";

		FormTranslation.init({"detectUserLanguage":"","firstPageOnly":"","options":"Spanish (Latin America)","originalLanguage":"es-419","primaryLanguage":"es-419","saveUserLanguage":"1","showStatus":"flag-with-nation","theme":"light-theme","version":"2"});

		/*INIT-END*/

	});



JotForm.prepareCalculationsOnTheFly([null,null,{"name":"enviar","qid":"2","text":"ENVIAR","type":"control_button"},{"name":"hazDoble","qid":"3","text":"Hola, gracias por contactarnos. Solicita aqu&iacute; m&aacute;s informaci&oacute;n y en breve uno de nuestros asesores entrar&aacute; en contacto contigo.","type":"control_text"},null,{"description":"","name":"correoElectronico","qid":"5","subLabel":"","text":"Correo Electronico","type":"control_email"},null,null,{"description":"","name":"comentarios","qid":"8","subLabel":"","text":"Comentarios (opcional)","type":"control_textarea"},{"name":"hazDoble9","qid":"9","text":"Con&nbsp;nosotros tus datos est&aacute;n seguros. Al dar clic al bot&oacute;n enviar, autorizas el tratamiento de tus datos personales para contacto y\u002Fo acciones de mercadotecnia por parte de Grupo Fame, y declaras haber le&iacute;do nuestro aviso de privacidad disponible aqu&iacute;.","type":"control_text"},{"description":"","name":"modeloDe","qid":"10","subLabel":"","text":"Modelo de interes","type":"control_dropdown"},null,null,{"description":"","name":"whatsapp","qid":"13","subLabel":"","text":"WhatsApp","type":"control_textbox"},{"description":"","name":"nombreCompleto","qid":"14","text":"Nombre completo","type":"control_fullname"},{"description":"","name":"agencia","qid":"15","subLabel":"","text":"Agencia","type":"control_email"},{"description":"","name":"procedencia","qid":"16","subLabel":"","text":"Procedencia","type":"control_email"},{"description":"","name":"tipo","qid":"17","subLabel":"","text":"Tipo","type":"control_email"},{"description":"","name":"objetivo","qid":"18","subLabel":"","text":"Objetivo","type":"control_email"},{"description":"","name":"unidad","qid":"19","subLabel":"","text":"Unidad","type":"control_email"},{"description":"","name":"asesor","qid":"20","subLabel":"","text":"Asesor ","type":"control_email"},{"description":"","name":"evento","qid":"21","subLabel":"","text":"Evento ","type":"control_email"},null,{"description":"","name":"kilometraje","qid":"23","subLabel":"","text":"Kilometraje","type":"control_textbox"},{"description":"","name":"ano","qid":"24","subLabel":"","text":"Ano","type":"control_textbox"},{"description":"","name":"favorVerificar","qid":"25","text":"Favor verificar que usted es humano","type":"control_captcha"},{"description":"","name":"solicitud","qid":"26","subLabel":"","text":"Solicitud","type":"control_email"}]);

setTimeout(function() {

	JotForm.paymentExtrasOnTheFly([null,null,{"name":"enviar","qid":"2","text":"ENVIAR","type":"control_button"},{"name":"hazDoble","qid":"3","text":"Hola, gracias por contactarnos. Solicita aqu&iacute; m&aacute;s informaci&oacute;n y en breve uno de nuestros asesores entrar&aacute; en contacto contigo.","type":"control_text"},null,{"description":"","name":"correoElectronico","qid":"5","subLabel":"","text":"Correo Electronico","type":"control_email"},null,null,{"description":"","name":"comentarios","qid":"8","subLabel":"","text":"Comentarios (opcional)","type":"control_textarea"},{"name":"hazDoble9","qid":"9","text":"Con&nbsp;nosotros tus datos est&aacute;n seguros. Al dar clic al bot&oacute;n enviar, autorizas el tratamiento de tus datos personales para contacto y\u002Fo acciones de mercadotecnia por parte de Grupo Fame, y declaras haber le&iacute;do nuestro aviso de privacidad disponible aqu&iacute;.","type":"control_text"},{"description":"","name":"modeloDe","qid":"10","subLabel":"","text":"Modelo de interes","type":"control_dropdown"},null,null,{"description":"","name":"whatsapp","qid":"13","subLabel":"","text":"WhatsApp","type":"control_textbox"},{"description":"","name":"nombreCompleto","qid":"14","text":"Nombre completo","type":"control_fullname"},{"description":"","name":"agencia","qid":"15","subLabel":"","text":"Agencia","type":"control_email"},{"description":"","name":"procedencia","qid":"16","subLabel":"","text":"Procedencia","type":"control_email"},{"description":"","name":"tipo","qid":"17","subLabel":"","text":"Tipo","type":"control_email"},{"description":"","name":"objetivo","qid":"18","subLabel":"","text":"Objetivo","type":"control_email"},{"description":"","name":"unidad","qid":"19","subLabel":"","text":"Unidad","type":"control_email"},{"description":"","name":"asesor","qid":"20","subLabel":"","text":"Asesor ","type":"control_email"},{"description":"","name":"evento","qid":"21","subLabel":"","text":"Evento ","type":"control_email"},null,{"description":"","name":"kilometraje","qid":"23","subLabel":"","text":"Kilometraje","type":"control_textbox"},{"description":"","name":"ano","qid":"24","subLabel":"","text":"Ano","type":"control_textbox"},{"description":"","name":"favorVerificar","qid":"25","text":"Favor verificar que usted es humano","type":"control_captcha"},{"description":"","name":"solicitud","qid":"26","subLabel":"","text":"Solicitud","type":"control_email"}]);}, 20); 

</script>



<div class="container">

	<div id="message">

<section class="form-container">
<form class="zp-form" action="https://submit.jotform.com/submit/200626906344857/" method="post" name="form_200626906344857" id="200626906344857" accept-charset="utf-8" autocomplete="on">
  <fieldset class="zp-form-grid">
    <h2 class="zp-form-title">Solicitar un Servicio</h2>

    <input type="hidden" name="formID" value="200626906344857" />
    <input type="hidden" id="JWTContainer" value="" />
    <input type="hidden" id="cardinalOrderNumber" value="" />
    <input type="hidden" id="input_15" value="BYD Constituyentes" name="q15_agencia"/>
    <input type="hidden" id="input_16" value="Pagina" name="q16_procedencia"/>
    <input type="hidden" id="input_17" value="NA" name="q17_tipo"/>
    <input type="hidden" id="input_18" value="Postventa" name="q18_objetivo"/>
    <input type="hidden" id="input_19" value="NA" name="q19_unidad"/>
    <input type="hidden" id="input_20" value="NA" name="q20_asesor"/>
    <input type="hidden" id="input_21" value="SIN" name="q21_evento"/>
    <input type="hidden" id="input_26" value="Cita de Servicio" name="q26_solicitud"/> 
    <?php $host= $_SERVER["HTTP_HOST"]; $url= $_SERVER["REQUEST_URI"];?>
    <input type="hidden" id="input_27" value="<?php echo "http://" . $host . $url; ?>" name="q27_origen" />

    <!-- Campo Nombre -->
    <div class="zp-form-field">
      <label for="first_14" class="zp-label">Nombre</label>
      <input type="text" id="first_14" name="q14_nombreCompleto[first]" class="zp-input" placeholder="Escribe aquí tu nombre" required>
    </div>

    <!-- Campo Correo -->
    <div class="zp-form-field">
      <label for="input_5" class="zp-label">Correo electrónico</label>
      <input type="email" id="input_5" name="q5_correoElectronico" class="zp-input" placeholder="Escribe aquí tu correo" required>
    </div>

    <!-- Campo WhatsApp -->
    <div class="zp-form-field">
      <label for="input_13" class="zp-label">WhatsApp</label>
      <input type="text" id="input_13" name="q13_whatsapp" class="zp-input" placeholder="Escribe aquí tu WhatsApp" required>
    </div>

    <!-- Selección Modelo -->
<div class="zp-form-field">
  <label for="modelo" class="zp-label">Modelo</label>
  <select name="modelo" id="modelo" required class="zp-input">
    <option value="">Selecciona un modelo</option>
    <?php foreach ($autos as $m): ?>
      <option value="<?= htmlspecialchars($m['id']) ?>"
        <?= ($modeloSeleccionado === $m['id']) ? "selected" : "" ?>>
        <?= htmlspecialchars($m['modelo']) ?>
      </option>
    <?php endforeach; ?>
  </select>
</div>

    <!-- Campo Kilometraje -->
    <div class="zp-form-field">
      <label for="input_23" class="zp-label">Kilometraje</label>
      <input type="text" id="input_23" name="q23_kilometraje" class="zp-input" placeholder="Escribe aquí el kilometraje" required>
    </div>

    <!-- Campo Año del Modelo -->
    <div class="zp-form-field">
      <label for="input_24" class="zp-label">Año del Modelo</label>
      <input type="text" id="input_24" name="q24_ano" class="zp-input" placeholder="Escribe aquí el año del modelo" required>
    </div>

    <!-- Campo Comentarios -->
    <div class="zp-form-field">
      <label for="input_8" class="zp-label">Comentarios</label>
      <textarea id="input_8" name="q8_comentarios" class="zp-textarea" rows="6" placeholder="Escribe aquí tus comentarios"></textarea>
    </div>

    <!-- Campo CAPTCHA invisible (reCAPTCHA) -->
    <div id="cid_25" class="zp-form-field" style="display: none;">
      <section data-wrapper-react="true" data-invisible-captcha="true">
        <div id="recaptcha_input_25" data-component="recaptcha" data-callback="recaptchaCallbackinput_25" data-size="invisible" data-badge="inline" data-expired-callback="recaptchaExpiredCallbackinput_25"></div>
        <input type="hidden" id="input_25" name="recaptcha" />
      </section>
    </div>

    <!-- Botón Enviar -->
    <div class="zp-form-action">
      <button type="submit" class="zp-button">
        ENVIAR
      </button>
    </div>

  </fieldset>
</form>

</section>

</div>

</div><!-- /.container -->
<script>
  const modelosDisponibles = <?php
    $modelos = array_map(function($auto) {
      return [
        'value' => strtolower(str_replace(' ', '', $auto['modelo'])),
        'label' => $auto['modelo']
      ];
    }, $autos);
    echo json_encode($modelos);
  ?>;
</script>

<script>
  const selectModelo = document.getElementById('modelo');

  modelosDisponibles.forEach(modelo => {
    const option = document.createElement('option');
    option.value = modelo.value;
    option.textContent = modelo.label;
    selectModelo.appendChild(option);
  });
</script>
