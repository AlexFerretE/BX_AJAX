<?
//подключаем пролог ядра bitrix
require($_SERVER["DOCUMENT_ROOT"]."/bitrix/header.php");
//устанавливаем заголовок страницы
$APPLICATION->SetTitle("AJAX");

   CJSCore::Init(array('ajax')); //Поддключаем ajax модуль. Битрикс библиотека 
   $sidAjax = 'testAjax'; //Создаем переменную со строкой

/*Условная конструкция которая проверяет пуст ajax_form и равен переменной sidAjax
если условие выполняется то очищает буфер и формирует json ответ для ajax  */   
if(isset($_REQUEST['ajax_form']) && $_REQUEST['ajax_form'] == $sidAjax){
   $GLOBALS['APPLICATION']->RestartBuffer();
   echo CUtil::PhpToJSObject(array(
            'RESULT' => 'HELLO',
            'ERROR' => ''
   ));
   die();
}

?>
<div class="group">
   <div id="block"></div >
   <div id="process">wait ... </div >
</div>
<script>
   window.BXDEBUG = true; // Включает режим отладки в Битрикс
function DEMOLoad(){
   BX.hide(BX("block")); //скрываем элемент с ИД block
   BX.show(BX("process")); // показываем элемент с ИД process
//отправка аякс запроса 
   BX.ajax.loadJSON(
      '<?=$APPLICATION->GetCurPage()?>?ajax_form=<?=$sidAjax?>', // формируем URL для запроса
      DEMOResponse //Запускаем функцию
   );
}
function DEMOResponse (data){
   BX.debug('AJAX-DEMOResponse ', data); // выводин в консоль информацию о data
   BX("block").innerHTML = data.RESULT; //обновляем элемент с результатом
   BX.show(BX("block")); //показать элемент
   BX.hide(BX("process")); //скрыть элемент

   BX.onCustomEvent( //генерируем событие
      BX(BX("block")),
      'DEMOUpdate'
   );
}

BX.ready(function(){ // услове: ждем загрузки докумнта
   /*
   BX.addCustomEvent(BX("block"), 'DEMOUpdate', function(){
      window.location.href = window.location.href;
   });
   */
   BX.hide(BX("block")); //скрыть элемент
   BX.hide(BX("process")); //скрыть элемент
   
   /*Делегируем событие в битрикс
   всем класам css_ajax добавляем обработчик клика */
    BX.bindDelegate(
      document.body, 'click', {className: 'css_ajax' },
      function(e){
         if(!e)
            e = window.event;
         
         DEMOLoad(); // запускаем функцию 
         return BX.PreventDefault(e); // отменяем дефолтное поведение браузера
      }
   );
   
});

</script>
<div class="css_ajax">click Me</div>
<?
//подключаем эпилог ядра bitrix
require($_SERVER["DOCUMENT_ROOT"]."/bitrix/footer.php");?>