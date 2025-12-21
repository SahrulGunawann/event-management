<?php


namespace Google\Service\BeyondCorp;

class Gateway extends \Google\Model
{
  
  public $type;
  
  public $uri;
  
  public $userPort;

  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
  
  public function setUri($uri)
  {
    $this->uri = $uri;
  }
  
  public function getUri()
  {
    return $this->uri;
  }
  
  public function setUserPort($userPort)
  {
    $this->userPort = $userPort;
  }
  
  public function getUserPort()
  {
    return $this->userPort;
  }
}


class_alias(Gateway::class, 'Google_Service_BeyondCorp_Gateway');
