<?php


namespace Google\Service\ShoppingContent;

class OrderreturnsRefundOperation extends \Google\Model
{
  
  public $fullRefund;
  protected $partialRefundType = OrderreturnsPartialRefund::class;
  protected $partialRefundDataType = '';
  
  public $paymentType;
  
  public $reasonText;
  
  public $returnRefundReason;

  
  public function setFullRefund($fullRefund)
  {
    $this->fullRefund = $fullRefund;
  }
  
  public function getFullRefund()
  {
    return $this->fullRefund;
  }
  
  public function setPartialRefund(OrderreturnsPartialRefund $partialRefund)
  {
    $this->partialRefund = $partialRefund;
  }
  
  public function getPartialRefund()
  {
    return $this->partialRefund;
  }
  
  public function setPaymentType($paymentType)
  {
    $this->paymentType = $paymentType;
  }
  
  public function getPaymentType()
  {
    return $this->paymentType;
  }
  
  public function setReasonText($reasonText)
  {
    $this->reasonText = $reasonText;
  }
  
  public function getReasonText()
  {
    return $this->reasonText;
  }
  
  public function setReturnRefundReason($returnRefundReason)
  {
    $this->returnRefundReason = $returnRefundReason;
  }
  
  public function getReturnRefundReason()
  {
    return $this->returnRefundReason;
  }
}


class_alias(OrderreturnsRefundOperation::class, 'Google_Service_ShoppingContent_OrderreturnsRefundOperation');
