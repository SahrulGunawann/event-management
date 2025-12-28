<?php


namespace Google\Service\ShoppingContent;

class OrderLineItemProductFee extends \Google\Model
{
  protected $amountType = Price::class;
  protected $amountDataType = '';
  
  public $name;

  
  public function setAmount(Price $amount)
  {
    $this->amount = $amount;
  }
  
  public function getAmount()
  {
    return $this->amount;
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


class_alias(OrderLineItemProductFee::class, 'Google_Service_ShoppingContent_OrderLineItemProductFee');
