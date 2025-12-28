<?php


namespace Google\Service\SQLAdmin;

class DatabaseInstanceFailoverReplica extends \Google\Model
{
  
  public $available;
  
  public $name;

  
  public function setAvailable($available)
  {
    $this->available = $available;
  }
  
  public function getAvailable()
  {
    return $this->available;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
}


class_alias(DatabaseInstanceFailoverReplica::class, 'Google_Service_SQLAdmin_DatabaseInstanceFailoverReplica');
