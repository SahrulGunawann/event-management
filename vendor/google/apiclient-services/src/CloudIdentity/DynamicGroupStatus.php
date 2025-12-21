<?php


namespace Google\Service\CloudIdentity;

class DynamicGroupStatus extends \Google\Model
{
  
  public const STATUS_STATUS_UNSPECIFIED = 'STATUS_UNSPECIFIED';
  
  public const STATUS_UP_TO_DATE = 'UP_TO_DATE';
  
  public const STATUS_UPDATING_MEMBERSHIPS = 'UPDATING_MEMBERSHIPS';
  
  public const STATUS_INVALID_QUERY = 'INVALID_QUERY';
  
  public $status;
  
  public $statusTime;

  
  public function setStatus($status)
  {
    $this->status = $status;
  }
  
  public function getStatus()
  {
    return $this->status;
  }
  
  public function setStatusTime($statusTime)
  {
    $this->statusTime = $statusTime;
  }
  
  public function getStatusTime()
  {
    return $this->statusTime;
  }
}


class_alias(DynamicGroupStatus::class, 'Google_Service_CloudIdentity_DynamicGroupStatus');
