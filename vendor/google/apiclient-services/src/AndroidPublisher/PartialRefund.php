<?php


namespace Google\Service\AndroidPublisher;

class PartialRefund extends \Google\Model
{
  
  public $refundId;
  protected $refundPreTaxAmountType = Price::class;
  protected $refundPreTaxAmountDataType = '';

  
  public function setRefundId($refundId)
  {
    $this->refundId = $refundId;
  }
  
  public function getRefundId()
  {
    return $this->refundId;
  }
  
  public function setRefundPreTaxAmount(Price $refundPreTaxAmount)
  {
    $this->refundPreTaxAmount = $refundPreTaxAmount;
  }
  
  public function getRefundPreTaxAmount()
  {
    return $this->refundPreTaxAmount;
  }
}


class_alias(PartialRefund::class, 'Google_Service_AndroidPublisher_PartialRefund');
