<?php


namespace Google\Service\Networkconnectivity;

class Warnings extends \Google\Model
{
  
  public const CODE_WARNING_UNSPECIFIED = 'WARNING_UNSPECIFIED';
  
  public const CODE_RESOURCE_NOT_ACTIVE = 'RESOURCE_NOT_ACTIVE';
  
  public const CODE_RESOURCE_BEING_MODIFIED = 'RESOURCE_BEING_MODIFIED';
  
  public $code;
  
  public $data;
  
  public $warningMessage;

  
  public function setCode($code)
  {
    $this->code = $code;
  }
  
  public function getCode()
  {
    return $this->code;
  }
  
  public function setData($data)
  {
    $this->data = $data;
  }
  
  public function getData()
  {
    return $this->data;
  }
  
  public function setWarningMessage($warningMessage)
  {
    $this->warningMessage = $warningMessage;
  }
  
  public function getWarningMessage()
  {
    return $this->warningMessage;
  }
}


class_alias(Warnings::class, 'Google_Service_Networkconnectivity_Warnings');
