<?php


namespace Google\Service\ShoppingContent;

class OrderLineItemProductVariantAttribute extends \Google\Model
{
  
  public $dimension;
  
  public $value;

  
  public function setDimension($dimension)
  {
    $this->dimension = $dimension;
  }
  
  public function getDimension()
  {
    return $this->dimension;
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


class_alias(OrderLineItemProductVariantAttribute::class, 'Google_Service_ShoppingContent_OrderLineItemProductVariantAttribute');
