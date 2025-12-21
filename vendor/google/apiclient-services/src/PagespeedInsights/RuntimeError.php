<?php


namespace Google\Service\PagespeedInsights;

class RuntimeError extends \Google\Model
{
  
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


class_alias(RuntimeError::class, 'Google_Service_PagespeedInsights_RuntimeError');
