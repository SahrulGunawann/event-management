<?php


namespace Google\Service\AndroidPublisher;

class AppEdit extends \Google\Model
{
  
  public $expiryTimeSeconds;
  
  public $id;

  
  public function setExpiryTimeSeconds($expiryTimeSeconds)
  {
    $this->expiryTimeSeconds = $expiryTimeSeconds;
  }
  
  public function getExpiryTimeSeconds()
  {
    return $this->expiryTimeSeconds;
  }
  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
}


class_alias(AppEdit::class, 'Google_Service_AndroidPublisher_AppEdit');
