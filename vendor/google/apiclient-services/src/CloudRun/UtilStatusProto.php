<?php


namespace Google\Service\CloudRun;

class UtilStatusProto extends \Google\Model
{
  
  public $canonicalCode;
  
  public $code;
  
  public $message;
  protected $messageSetType = Proto2BridgeMessageSet::class;
  protected $messageSetDataType = '';
  
  public $space;

  
  public function setCanonicalCode($canonicalCode)
  {
    $this->canonicalCode = $canonicalCode;
  }
  
  public function getCanonicalCode()
  {
    return $this->canonicalCode;
  }
  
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
  
  public function setMessageSet(Proto2BridgeMessageSet $messageSet)
  {
    $this->messageSet = $messageSet;
  }
  
  public function getMessageSet()
  {
    return $this->messageSet;
  }
  
  public function setSpace($space)
  {
    $this->space = $space;
  }
  
  public function getSpace()
  {
    return $this->space;
  }
}


class_alias(UtilStatusProto::class, 'Google_Service_CloudRun_UtilStatusProto');
