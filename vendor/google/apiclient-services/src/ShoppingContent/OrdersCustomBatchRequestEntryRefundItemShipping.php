<?php


namespace Google\Service\ShoppingContent;

class OrdersCustomBatchRequestEntryRefundItemShipping extends \Google\Model
{
  protected $amountType = Price::class;
  protected $amountDataType = '';
  
  public $fullRefund;

  
  public function setAmount(Price $amount)
  {
    $this->amount = $amount;
  }
  
  public function getAmount()
  {
    return $this->amount;
  }
  
  public function setFullRefund($fullRefund)
  {
    $this->fullRefund = $fullRefund;
  }
  
  public function getFullRefund()
  {
    return $this->fullRefund;
  }
}


class_alias(OrdersCustomBatchRequestEntryRefundItemShipping::class, 'Google_Service_ShoppingContent_OrdersCustomBatchRequestEntryRefundItemShipping');
