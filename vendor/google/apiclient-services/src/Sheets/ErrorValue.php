<?php


namespace Google\Service\Sheets;

class ErrorValue extends \Google\Model
{
  
  public const TYPE_ERROR_TYPE_UNSPECIFIED = 'ERROR_TYPE_UNSPECIFIED';
  
  public const TYPE_ERROR = 'ERROR';
  
  public const TYPE_NULL_VALUE = 'NULL_VALUE';
  
  public const TYPE_DIVIDE_BY_ZERO = 'DIVIDE_BY_ZERO';
  
  public const TYPE_VALUE = 'VALUE';
  
  public const TYPE_REF = 'REF';
  
  public const TYPE_NAME = 'NAME';
  
  public const TYPE_NUM = 'NUM';
  
  public const TYPE_N_A = 'N_A';
  
  public const TYPE_LOADING = 'LOADING';
  
  public $message;
  
  public $type;

  
  public function setMessage($message)
  {
    $this->message = $message;
  }
  
  public function getMessage()
  {
    return $this->message;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
}


class_alias(ErrorValue::class, 'Google_Service_Sheets_ErrorValue');
