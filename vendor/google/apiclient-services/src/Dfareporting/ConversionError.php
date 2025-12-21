<?php


namespace Google\Service\Dfareporting;

class ConversionError extends \Google\Model
{
  public const CODE_INVALID_ARGUMENT = 'INVALID_ARGUMENT';
  public const CODE_INTERNAL = 'INTERNAL';
  public const CODE_PERMISSION_DENIED = 'PERMISSION_DENIED';
  public const CODE_NOT_FOUND = 'NOT_FOUND';
  
  public $code;
  
  public $kind;
  
  public $message;

  
  public function setCode($code)
  {
    $this->code = $code;
  }
  
  public function getCode()
  {
    return $this->code;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setMessage($message)
  {
    $this->message = $message;
  }
  
  public function getMessage()
  {
    return $this->message;
  }
}


class_alias(ConversionError::class, 'Google_Service_Dfareporting_ConversionError');
