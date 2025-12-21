<?php


namespace Google\Service\Pubsub;

class JavaScriptUDF extends \Google\Model
{
  
  public $code;
  
  public $functionName;

  
  public function setCode($code)
  {
    $this->code = $code;
  }
  
  public function getCode()
  {
    return $this->code;
  }
  
  public function setFunctionName($functionName)
  {
    $this->functionName = $functionName;
  }
  
  public function getFunctionName()
  {
    return $this->functionName;
  }
}


class_alias(JavaScriptUDF::class, 'Google_Service_Pubsub_JavaScriptUDF');
