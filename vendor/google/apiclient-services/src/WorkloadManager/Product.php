<?php


namespace Google\Service\WorkloadManager;

class Product extends \Google\Model
{
  
  public $name;
  
  public $version;

  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setVersion($version)
  {
    $this->version = $version;
  }
  
  public function getVersion()
  {
    return $this->version;
  }
}


class_alias(Product::class, 'Google_Service_WorkloadManager_Product');
