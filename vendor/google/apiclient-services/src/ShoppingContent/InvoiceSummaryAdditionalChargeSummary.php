<?php


namespace Google\Service\ShoppingContent;

class InvoiceSummaryAdditionalChargeSummary extends \Google\Model
{
  protected $totalAmountType = Amount::class;
  protected $totalAmountDataType = '';
  
  public $type;

  
  public function setTotalAmount(Amount $totalAmount)
  {
    $this->totalAmount = $totalAmount;
  }
  
  public function getTotalAmount()
  {
    return $this->totalAmount;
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


class_alias(InvoiceSummaryAdditionalChargeSummary::class, 'Google_Service_ShoppingContent_InvoiceSummaryAdditionalChargeSummary');
