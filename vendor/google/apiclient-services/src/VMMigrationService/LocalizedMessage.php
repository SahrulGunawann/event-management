<?php


namespace Google\Service\VMMigrationService;

class LocalizedMessage extends \Google\Model
{
  
  public $locale;
  
  public $message;

  
  public function setLocale($locale)
  {
    $this->locale = $locale;
  }
  
  public function getLocale()
  {
    return $this->locale;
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


class_alias(LocalizedMessage::class, 'Google_Service_VMMigrationService_LocalizedMessage');
