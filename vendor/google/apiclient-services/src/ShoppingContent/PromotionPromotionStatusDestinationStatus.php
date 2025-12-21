<?php


namespace Google\Service\ShoppingContent;

class PromotionPromotionStatusDestinationStatus extends \Google\Model
{
  
  public const STATUS_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATUS_IN_REVIEW = 'IN_REVIEW';
  
  public const STATUS_REJECTED = 'REJECTED';
  
  public const STATUS_LIVE = 'LIVE';
  
  public const STATUS_STOPPED = 'STOPPED';
  
  public const STATUS_EXPIRED = 'EXPIRED';
  
  public const STATUS_PENDING = 'PENDING';
  
  public $destination;
  
  public $status;

  
  public function setDestination($destination)
  {
    $this->destination = $destination;
  }
  
  public function getDestination()
  {
    return $this->destination;
  }
  
  public function setStatus($status)
  {
    $this->status = $status;
  }
  
  public function getStatus()
  {
    return $this->status;
  }
}


class_alias(PromotionPromotionStatusDestinationStatus::class, 'Google_Service_ShoppingContent_PromotionPromotionStatusDestinationStatus');
