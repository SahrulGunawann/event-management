<?php


namespace Google\Service\ShoppingContent;

class Brand extends \Google\Model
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


class_alias(Brand::class, 'Google_Service_ShoppingContent_Brand');
