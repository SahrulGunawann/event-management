<?php


namespace Google\Service\ShoppingContent;

class OrdersRefundOrderRequest extends \Google\Model
{
  protected $amountType = MonetaryAmount::class;
  protected $amountDataType = '';
  
  public $fullRefund;
  
  public $operationId;
  
  public $reason;
  
  public $reasonText;

  
  public function setAmount(MonetaryAmount $amount)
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
  
  public function setOperationId($operationId)
  {
    $this->operationId = $operationId;
  }
  
  public function getOperationId()
  {
    return $this->operationId;
  }
  
  public function setReason($reason)
  {
    $this->reason = $reason;
  }
  
  public function getReason()
  {
    return $this->reason;
  }
  
  public function setReasonText($reasonText)
  {
    $this->reasonText = $reasonText;
  }
  
  public function getReasonText()
  {
    return $this->reasonText;
  }
}


class_alias(OrdersRefundOrderRequest::class, 'Google_Service_ShoppingContent_OrdersRefundOrderRequest');
