<?php


namespace Google\Service\AndroidPublisher;

class RefundEvent extends \Google\Model
{
  
  public const REFUND_REASON_REFUND_REASON_UNSPECIFIED = 'REFUND_REASON_UNSPECIFIED';
  
  public const REFUND_REASON_OTHER = 'OTHER';
  
  public const REFUND_REASON_CHARGEBACK = 'CHARGEBACK';
  
  public $eventTime;
  protected $refundDetailsType = RefundDetails::class;
  protected $refundDetailsDataType = '';
  
  public $refundReason;

  
  public function setEventTime($eventTime)
  {
    $this->eventTime = $eventTime;
  }
  
  public function getEventTime()
  {
    return $this->eventTime;
  }
  
  public function setRefundDetails(RefundDetails $refundDetails)
  {
    $this->refundDetails = $refundDetails;
  }
  
  public function getRefundDetails()
  {
    return $this->refundDetails;
  }
  
  public function setRefundReason($refundReason)
  {
    $this->refundReason = $refundReason;
  }
  
  public function getRefundReason()
  {
    return $this->refundReason;
  }
}


class_alias(RefundEvent::class, 'Google_Service_AndroidPublisher_RefundEvent');
