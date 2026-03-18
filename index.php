<?
//подключаем пролог ядра bitrix
require($_SERVER["DOCUMENT_ROOT"]."/bitrix/header.php");
//устанавливаем заголовок страницы
$APPLICATION->SetTitle("AJAX");

//инициализируем расширение
   CJSCore::Init(array('ajax'));
   $sidAjax = 'testAjax';
   //Блок обработки запроса
if(isset($_REQUEST['ajax_form']) && $_REQUEST['ajax_form'] == $sidAjax){
   $GLOBALS['APPLICATION']->RestartBuffer();

   //Преобразуем массив в формат JSON и выводим его
   echo CUtil::PhpToJSObject(array(
            'RESULT' => 'HELLO',
            'ERROR' => ''
   ));
   //Завершаем скрипт, чтобы не подгружался футер
   die();
}
?>

<!--HTML разметка-->
<div class="group">
   <div id="block"></div > <!--Сюда будет выведен результат запроса -->
   <div id="process">wait ... </div > <!--Индикатор процесса загрузки -->
</div>

<script>
/**Включаем режим вывода отладочной инфы в консоль браузера */
   window.BXDEBUG = true;
   /**Функция для запуска загрузки */
function DEMOLoad(){
   BX.hide(BX("block")); /**Скрываем блок с результатом*/
   BX.show(BX("process")); /**Индикатор загрузки*/
   /**Запрос к серверу и получение данных в формате JSON, первый параметр - текущий URL с флагом для разраба, второй параметр - функция. которая обработает ответ */
   BX.ajax.loadJSON(
      '<?=$APPLICATION->GetCurPage()?>?ajax_form=<?=$sidAjax?>',
      DEMOResponse
   );
}
/**функция обработки ответа */
function DEMOResponse (data){
    //Вывод лога в консоль
   BX.debug('AJAX-DEMOResponse ', data);
   //Находим элемент по ID и записываем в него значение из пришедшего объекта
   BX("block").innerHTML = data.RESULT;
   //показываем блок с результатом
   BX.show(BX("block"));
   //скрываем индикатор "wait"
   BX.hide(BX("process"));

   //Создаем пользовательское событие 'DEMOUpdate'на узле #block. Это позволяет другим скриптам узнать, что данные обновились
   BX.onCustomEvent(
      BX(BX("block")),
      'DEMOUpdate'
   );
}

/**Весь код внутри выполнится только после полной загрузки структуры документа */
BX.ready(function(){
   /*
   BX.addCustomEvent(BX("block"), 'DEMOUpdate', function(){
      window.location.href = window.location.href;
   });
   */

   //При первичной загрузке скрываем рабочие блоки
   BX.hide(BX("block"));
   BX.hide(BX("process"));
   
    BX.bindDelegate( //вешаем обработчик, реагирующий на клики только по элементам с классов 'css_ajax'
      document.body, 'click', {className: 'css_ajax' },
      function(e){
         if(!e)
            e = window.event;
         
         DEMOLoad(); //Запускаем процесс 'css_ajax'
         return BX.PreventDefault(e);
      }
   );
});
</script>
<!--элемент по клику на который сработает скрипт-->
<div class="css_ajax">click Me</div> 
<?
//подключаем эпилог ядра bitrix
require($_SERVER["DOCUMENT_ROOT"]."/bitrix/footer.php");?>