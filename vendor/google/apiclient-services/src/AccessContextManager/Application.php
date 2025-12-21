<?php


namespace Google\Service\AccessContextManager;

class Application extends \Google\Model
{
  
  public $clientId;
  
  public $name;

  
  public function setClientId($clientId)
  {
    $this->clientId = $clientId;
  }
  
  public function getClientId()
  {
    return $this->clientId;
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


class_alias(Application::class, 'Google_Service_AccessContextManager_Application');
