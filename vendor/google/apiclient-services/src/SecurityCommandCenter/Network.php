<?php


namespace Google\Service\SecurityCommandCenter;

class Network extends \Google\Model
{
  
  public $name;

  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
}


class_alias(Network::class, 'Google_Service_SecurityCommandCenter_Network');
