<?php


namespace Google\Service\AndroidPublisher;

class PartialRefundEvent extends \Google\Model
{
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_PENDING = 'PENDING';
  
  public const STATE_PROCESSED_SUCCESSFULLY = 'PROCESSED_SUCCESSFULLY';
  
  public $createTime;
  
  public $processTime;
  protected $refundDetailsType = RefundDetails::class;
  protected $refundDetailsDataType = '';
  
  public $state;

  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setProcessTime($processTime)
  {
    $this->processTime = $processTime;
  }
  
  public function getProcessTime()
  {
    return $this->processTime;
  }
  
  public function setRefundDetails(RefundDetails $refundDetails)
  {
    $this->refundDetails = $refundDetails;
  }
  
  public function getRefundDetails()
  {
    return $this->refundDetails;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
}


class_alias(PartialRefundEvent::class, 'Google_Service_AndroidPublisher_PartialRefundEvent');
