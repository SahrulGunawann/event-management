<?php


namespace Google\Service\FirebaseManagement;

class StatusProto extends \Google\Model
{
  
  public $canonicalCode;
  
  public $code;
  
  public $message;
  protected $messageSetType = MessageSet::class;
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
  
  public function setMessageSet(MessageSet $messageSet)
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


class_alias(StatusProto::class, 'Google_Service_FirebaseManagement_StatusProto');
