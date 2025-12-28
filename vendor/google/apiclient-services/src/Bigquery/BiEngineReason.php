<?php


namespace Google\Service\Bigquery;

class BiEngineReason extends \Google\Model
{
  
  public const CODE_CODE_UNSPECIFIED = 'CODE_UNSPECIFIED';
  
  public const CODE_NO_RESERVATION = 'NO_RESERVATION';
  
  public const CODE_INSUFFICIENT_RESERVATION = 'INSUFFICIENT_RESERVATION';
  
  public const CODE_UNSUPPORTED_SQL_TEXT = 'UNSUPPORTED_SQL_TEXT';
  
  public const CODE_INPUT_TOO_LARGE = 'INPUT_TOO_LARGE';
  
  public const CODE_OTHER_REASON = 'OTHER_REASON';
  
  public const CODE_TABLE_EXCLUDED = 'TABLE_EXCLUDED';
  
  public $code;
  
  public $message;

  
  public function setCode($code)
  {
    $this->code = $code;
  }
  
  public function getCode()
  {
    return $this->code;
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


class_alias(BiEngineReason::class, 'Google_Service_Bigquery_BiEngineReason');
