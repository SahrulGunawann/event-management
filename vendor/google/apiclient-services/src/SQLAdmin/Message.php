<?php


namespace Google\Service\SQLAdmin;

class Message extends \Google\Model
{
  
  public $message;
  
  public $severity;

  
  public function setMessage($message)
  {
    $this->message = $message;
  }
  
  public function getMessage()
  {
    return $this->message;
  }
  
  public function setSeverity($severity)
  {
    $this->severity = $severity;
  }
  
  public function getSeverity()
  {
    return $this->severity;
  }
}


class_alias(Message::class, 'Google_Service_SQLAdmin_Message');
