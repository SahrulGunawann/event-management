<?php


namespace Google\Service\ShoppingContent;

class UnitInvoiceTaxLine extends \Google\Model
{
  protected $taxAmountType = Price::class;
  protected $taxAmountDataType = '';
  
  public $taxName;
  
  public $taxType;

  
  public function setTaxAmount(Price $taxAmount)
  {
    $this->taxAmount = $taxAmount;
  }
  
  public function getTaxAmount()
  {
    return $this->taxAmount;
  }
  
  public function setTaxName($taxName)
  {
    $this->taxName = $taxName;
  }
  
  public function getTaxName()
  {
    return $this->taxName;
  }
  
  public function setTaxType($taxType)
  {
    $this->taxType = $taxType;
  }
  
  public function getTaxType()
  {
    return $this->taxType;
  }
}


class_alias(UnitInvoiceTaxLine::class, 'Google_Service_ShoppingContent_UnitInvoiceTaxLine');
