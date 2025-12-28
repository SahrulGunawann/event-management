<?php


namespace Google\Service\ShoppingContent;

class UnitInvoiceAdditionalCharge extends \Google\Model
{
  protected $additionalChargeAmountType = Amount::class;
  protected $additionalChargeAmountDataType = '';
  
  public $type;

  
  public function setAdditionalChargeAmount(Amount $additionalChargeAmount)
  {
    $this->additionalChargeAmount = $additionalChargeAmount;
  }
  
  public function getAdditionalChargeAmount()
  {
    return $this->additionalChargeAmount;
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


class_alias(UnitInvoiceAdditionalCharge::class, 'Google_Service_ShoppingContent_UnitInvoiceAdditionalCharge');
