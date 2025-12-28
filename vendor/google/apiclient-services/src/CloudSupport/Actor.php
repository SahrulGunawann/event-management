<?php


namespace Google\Service\CloudSupport;

class Actor extends \Google\Model
{
  
  public $displayName;
  
  public $email;
  
  public $googleSupport;
  
  public $username;

  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setEmail($email)
  {
    $this->email = $email;
  }
  
  public function getEmail()
  {
    return $this->email;
  }
  
  public function setGoogleSupport($googleSupport)
  {
    $this->googleSupport = $googleSupport;
  }
  
  public function getGoogleSupport()
  {
    return $this->googleSupport;
  }
  
  public function setUsername($username)
  {
    $this->username = $username;
  }
  
  public function getUsername()
  {
    return $this->username;
  }
}


class_alias(Actor::class, 'Google_Service_CloudSupport_Actor');
