<?php


namespace Google\Service\Datastream;

class Error extends \Google\Model
{
  
  public $details;
  
  public $errorTime;
  
  public $errorUuid;
  
  public $message;
  
  public $reason;

  
  public function setDetails($details)
  {
    $this->details = $details;
  }
  
  public function getDetails()
  {
    return $this->details;
  }
  
  public function setErrorTime($errorTime)
  {
    $this->errorTime = $errorTime;
  }
  
  public function getErrorTime()
  {
    return $this->errorTime;
  }
  
  public function setErrorUuid($errorUuid)
  {
    $this->errorUuid = $errorUuid;
  }
  
  public function getErrorUuid()
  {
    return $this->errorUuid;
  }
  
  public function setMessage($message)
  {
    $this->message = $message;
  }
  
  public function getMessage()
  {
    return $this->message;
  }
  
  public function setReason($reason)
  {
    $this->reason = $reason;
  }
  
  public function getReason()
  {
    return $this->reason;
  }
}


class_alias(Error::class, 'Google_Service_Datastream_Error');
