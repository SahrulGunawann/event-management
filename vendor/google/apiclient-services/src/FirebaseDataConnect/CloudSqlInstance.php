<?php


namespace Google\Service\FirebaseDataConnect;

class CloudSqlInstance extends \Google\Model
{
  
  public $instance;

  
  public function setInstance($instance)
  {
    $this->instance = $instance;
  }
  
  public function getInstance()
  {
    return $this->instance;
  }
}


class_alias(CloudSqlInstance::class, 'Google_Service_FirebaseDataConnect_CloudSqlInstance');
