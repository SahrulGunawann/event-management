<?php


namespace Google\Service\GKEHub;

class PolicyBinding extends \Google\Model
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


class_alias(PolicyBinding::class, 'Google_Service_GKEHub_PolicyBinding');
