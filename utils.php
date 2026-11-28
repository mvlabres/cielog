<?php

    function errorAlert($msg){
        alert('alert-danger', $msg);
    }

    function successAlert($msg){
        alert('alert-success', $msg);
    }

    function warningAlert($msg){
      alert('alert-warning', $msg);
  }

  function alert($type, $msg){
    echo '<div class="alert '.$type.' alert-dismissible fade show" role="alert">
      '.$msg.'<button type="button" class="close" data-dismiss="alert" aria-label="Close">
        <span aria-hidden="true">&times;</span>
      </button>
    </div>';
  }

  // token de uso unico para impedir que o mesmo formulario seja processado mais de uma vez
  function generateFormToken(){

    $token = bin2hex(random_bytes(16));

    if(!isset($_SESSION['form_tokens'])) $_SESSION['form_tokens'] = [];

    $_SESSION['form_tokens'][$token] = time();

    //mantem apenas os ultimos tokens gerados
    $_SESSION['form_tokens'] = array_slice($_SESSION['form_tokens'], -20, null, true);

    return $token;
  }

  function consumeFormToken($token){

    if(empty($token) || !isset($_SESSION['form_tokens'][$token])) return false;

    unset($_SESSION['form_tokens'][$token]);
    return true;
  }

  function setRotation(){

    $ROTATION_TYPES = ['07:00 às 19:00hr', '19:00 às 07:00hr'];

    $rotationAStart = date("H:i", strtotime('07:00'));
    $rotationAEnd = date("H:i", strtotime('19:00'));

    $timeNow = date("H:i");

    return ($timeNow >= $rotationAStart && $timeNow < $rotationAEnd ) ? $ROTATION_TYPES[0] : $ROTATION_TYPES[1];
  }

  function checkClientDataPermission($clientId){

    if(checkUserPermission()) return true;
    return $_SESSION['client'] == $clientId;
  }

  function checkUserPermission(){
    return ($_SESSION['type'] == 'adm' || $_SESSION['type'] == 'operator');
  }

  function getClientIfContains(){
    return (is_null($_SESSION['client'])) ? null : $_SESSION['client']; 
  }


  // declaração de variáveis globais

  $GLOBAL_USER_TYPES = ['adm' => 'Administrador', 'client' => 'Cliente', 'operator' => 'Operador'];
  $GLOBAL_MONTHS = ['01'=>'JANEIRO', '02'=>'FEVEREIRO', '03'=>'MARÇO', '04'=>'ABRIL', '05'=>'MAIO', '06'=>'JUNHO', '07'=>'JULHO', '08'=>'AGOSTO', '09'=>'SETEMBRO', '10'=>'OUTUBRO', '11'=>'NOVEMBRO', '12'=>'DEZEMBRO'];

  $DRIVER_RECORD_TYPES = ['driver'=> 'Motorista', 'guest'=> 'Visitante', 'other'=> 'Outros'];
  $DRIVER_STATUS = ['active'=> 'Ativo', 'block'=> 'Bloqueado'];
  $EMPLOYEE_STATUS = ['active'=> 'Ativo', 'block'=> 'Bloqueado'];

  $OPERATION_TYPES = ['carga', 'descarga', 'outros'];
?>