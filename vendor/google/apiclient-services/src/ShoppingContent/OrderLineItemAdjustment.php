<?php


namespace Google\Service\ShoppingContent;

class OrderLineItemAdjustment extends \Google\Model
{
  protected $priceAdjustmentType = Price::class;
  protected $priceAdjustmentDataType = '';
  protected $taxAdjustmentType = Price::class;
  protected $taxAdjustmentDataType = '';
  
  public $type;

  
  public function setPriceAdjustment(Price $priceAdjustment)
  {
    $this->priceAdjustment = $priceAdjustment;
  }
  
  public function getPriceAdjustment()
  {
    return $this->priceAdjustment;
  }
  
  public function setTaxAdjustment(Price $taxAdjustment)
  {
    $this->taxAdjustment = $taxAdjustment;
  }
  
  public function getTaxAdjustment()
  {
    return $this->taxAdjustment;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
}


class_alias(OrderLineItemAdjustment::class, 'Google_Service_ShoppingContent_OrderLineItemAdjustment');
