<?php


namespace Google\Service\SecurityCommandCenter;

class LoadBalancer extends \Google\Model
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


class_alias(LoadBalancer::class, 'Google_Service_SecurityCommandCenter_LoadBalancer');
