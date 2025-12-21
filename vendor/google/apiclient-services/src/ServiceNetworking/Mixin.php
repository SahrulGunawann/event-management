<?php


namespace Google\Service\ServiceNetworking;

class Mixin extends \Google\Model
{
  
  public $name;
  
  public $root;

  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setRoot($root)
  {
    $this->root = $root;
  }
  
  public function getRoot()
  {
    return $this->root;
  }
}


class_alias(Mixin::class, 'Google_Service_ServiceNetworking_Mixin');
