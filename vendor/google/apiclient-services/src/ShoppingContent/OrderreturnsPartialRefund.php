<?php


namespace Google\Service\ShoppingContent;

class OrderreturnsPartialRefund extends \Google\Model
{
  protected $priceAmountType = Price::class;
  protected $priceAmountDataType = '';
  protected $taxAmountType = Price::class;
  protected $taxAmountDataType = '';

  
  public function setPriceAmount(Price $priceAmount)
  {
    $this->priceAmount = $priceAmount;
  }
  
  public function getPriceAmount()
  {
    return $this->priceAmount;
  }
  
  public function setTaxAmount(Price $taxAmount)
  {
    $this->taxAmount = $taxAmount;
  }
  
  public function getTaxAmount()
  {
    return $this->taxAmount;
  }
}


class_alias(OrderreturnsPartialRefund::class, 'Google_Service_ShoppingContent_OrderreturnsPartialRefund');
