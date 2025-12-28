<?php


namespace Google\Service\Directory;

class ChromeOsDeviceRecentUsers extends \Google\Model
{
  
  public $email;
  
  public $type;

  
  public function setEmail($email)
  {
    $this->email = $email;
  }
  
  public function getEmail()
  {
    return $this->email;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
}


class_alias(ChromeOsDeviceRecentUsers::class, 'Google_Service_Directory_ChromeOsDeviceRecentUsers');
