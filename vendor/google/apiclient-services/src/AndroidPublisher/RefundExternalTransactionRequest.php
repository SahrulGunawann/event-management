<?php


namespace Google\Service\AndroidPublisher;

class RefundExternalTransactionRequest extends \Google\Model
{
  protected $fullRefundType = FullRefund::class;
  protected $fullRefundDataType = '';
  protected $partialRefundType = PartialRefund::class;
  protected $partialRefundDataType = '';
  
  public $refundTime;

  
  public function setFullRefund(FullRefund $fullRefund)
  {
    $this->fullRefund = $fullRefund;
  }
  
  public function getFullRefund()
  {
    return $this->fullRefund;
  }
  
  public function setPartialRefund(PartialRefund $partialRefund)
  {
    $this->partialRefund = $partialRefund;
  }
  
  public function getPartialRefund()
  {
    return $this->partialRefund;
  }
  
  public function setRefundTime($refundTime)
  {
    $this->refundTime = $refundTime;
  }
  
  public function getRefundTime()
  {
    return $this->refundTime;
  }
}


class_alias(RefundExternalTransactionRequest::class, 'Google_Service_AndroidPublisher_RefundExternalTransactionRequest');
