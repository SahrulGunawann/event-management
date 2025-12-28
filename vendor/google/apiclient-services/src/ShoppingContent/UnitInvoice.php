<?php


namespace Google\Service\ShoppingContent;

class UnitInvoice extends \Google\Collection
{
  protected $collection_key = 'unitPriceTaxes';
  protected $additionalChargesType = UnitInvoiceAdditionalCharge::class;
  protected $additionalChargesDataType = 'array';
  protected $unitPriceType = Price::class;
  protected $unitPriceDataType = '';
  protected $unitPriceTaxesType = UnitInvoiceTaxLine::class;
  protected $unitPriceTaxesDataType = 'array';

  
  public function setAdditionalCharges($additionalCharges)
  {
    $this->additionalCharges = $additionalCharges;
  }
  
  public function getAdditionalCharges()
  {
    return $this->additionalCharges;
  }
  
  public function setUnitPrice(Price $unitPrice)
  {
    $this->unitPrice = $unitPrice;
  }
  
  public function getUnitPrice()
  {
    return $this->unitPrice;
  }
  
  public function setUnitPriceTaxes($unitPriceTaxes)
  {
    $this->unitPriceTaxes = $unitPriceTaxes;
  }
  
  public function getUnitPriceTaxes()
  {
    return $this->unitPriceTaxes;
  }
}


class_alias(UnitInvoice::class, 'Google_Service_ShoppingContent_UnitInvoice');
