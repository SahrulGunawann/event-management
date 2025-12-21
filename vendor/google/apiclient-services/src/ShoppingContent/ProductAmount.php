<?php


namespace Google\Service\ShoppingContent;

class ProductAmount extends \Google\Model
{
  protected $priceAmountType = Price::class;
  protected $priceAmountDataType = '';
  protected $remittedTaxAmountType = Price::class;
  protected $remittedTaxAmountDataType = '';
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
  
  public function setRemittedTaxAmount(Price $remittedTaxAmount)
  {
    $this->remittedTaxAmount = $remittedTaxAmount;
  }
  
  public function getRemittedTaxAmount()
  {
    return $this->remittedTaxAmount;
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


class_alias(ProductAmount::class, 'Google_Service_ShoppingContent_ProductAmount');
