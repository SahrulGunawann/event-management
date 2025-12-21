<?php


namespace Google\Service\ShoppingContent;

class ProductUnitPricingBaseMeasure extends \Google\Model
{
  
  public $unit;
  
  public $value;

  
  public function setUnit($unit)
  {
    $this->unit = $unit;
  }
  
  public function getUnit()
  {
    return $this->unit;
  }
  
  public function setValue($value)
  {
    $this->value = $value;
  }
  
  public function getValue()
  {
    return $this->value;
  }
}


class_alias(ProductUnitPricingBaseMeasure::class, 'Google_Service_ShoppingContent_ProductUnitPricingBaseMeasure');
