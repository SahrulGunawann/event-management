<?php


namespace Google\Service\ShoppingContent;

class BreakdownRegion extends \Google\Model
{
  
  public $code;
  
  public $name;

  
  public function setCode($code)
  {
    $this->code = $code;
  }
  
  public function getCode()
  {
    return $this->code;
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


class_alias(BreakdownRegion::class, 'Google_Service_ShoppingContent_BreakdownRegion');
