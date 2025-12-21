<?php


namespace Google\Service\ContainerAnalysis;

class Product extends \Google\Model
{
  
  public $genericUri;
  
  public $id;
  
  public $name;

  
  public function setGenericUri($genericUri)
  {
    $this->genericUri = $genericUri;
  }
  
  public function getGenericUri()
  {
    return $this->genericUri;
  }
  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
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


class_alias(Product::class, 'Google_Service_ContainerAnalysis_Product');
