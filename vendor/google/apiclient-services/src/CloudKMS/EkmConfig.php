<?php


namespace Google\Service\CloudKMS;

class EkmConfig extends \Google\Model
{
  
  public $defaultEkmConnection;
  
  public $name;

  
  public function setDefaultEkmConnection($defaultEkmConnection)
  {
    $this->defaultEkmConnection = $defaultEkmConnection;
  }
  
  public function getDefaultEkmConnection()
  {
    return $this->defaultEkmConnection;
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


class_alias(EkmConfig::class, 'Google_Service_CloudKMS_EkmConfig');
