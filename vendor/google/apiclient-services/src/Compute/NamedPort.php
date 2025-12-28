<?php


namespace Google\Service\Compute;

class NamedPort extends \Google\Model
{
  
  public $name;
  
  public $port;

  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setPort($port)
  {
    $this->port = $port;
  }
  
  public function getPort()
  {
    return $this->port;
  }
}


class_alias(NamedPort::class, 'Google_Service_Compute_NamedPort');
