<?php


namespace Google\Service\ServiceManagement;

class Rollout extends \Google\Model
{
  
  public const STATUS_ROLLOUT_STATUS_UNSPECIFIED = 'ROLLOUT_STATUS_UNSPECIFIED';
  
  public const STATUS_IN_PROGRESS = 'IN_PROGRESS';
  
  public const STATUS_SUCCESS = 'SUCCESS';
  
  public const STATUS_CANCELLED = 'CANCELLED';
  
  public const STATUS_FAILED = 'FAILED';
  
  public const STATUS_PENDING = 'PENDING';
  
  public const STATUS_FAILED_ROLLED_BACK = 'FAILED_ROLLED_BACK';
  
  public $createTime;
  
  public $createdBy;
  protected $deleteServiceStrategyType = DeleteServiceStrategy::class;
  protected $deleteServiceStrategyDataType = '';
  
  public $rolloutId;
  
  public $serviceName;
  
  public $status;
  protected $trafficPercentStrategyType = TrafficPercentStrategy::class;
  protected $trafficPercentStrategyDataType = '';

  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setCreatedBy($createdBy)
  {
    $this->createdBy = $createdBy;
  }
  
  public function getCreatedBy()
  {
    return $this->createdBy;
  }
  
  public function setDeleteServiceStrategy(DeleteServiceStrategy $deleteServiceStrategy)
  {
    $this->deleteServiceStrategy = $deleteServiceStrategy;
  }
  
  public function getDeleteServiceStrategy()
  {
    return $this->deleteServiceStrategy;
  }
  
  public function setRolloutId($rolloutId)
  {
    $this->rolloutId = $rolloutId;
  }
  
  public function getRolloutId()
  {
    return $this->rolloutId;
  }
  
  public function setServiceName($serviceName)
  {
    $this->serviceName = $serviceName;
  }
  
  public function getServiceName()
  {
    return $this->serviceName;
  }
  
  public function setStatus($status)
  {
    $this->status = $status;
  }
  
  public function getStatus()
  {
    return $this->status;
  }
  
  public function setTrafficPercentStrategy(TrafficPercentStrategy $trafficPercentStrategy)
  {
    $this->trafficPercentStrategy = $trafficPercentStrategy;
  }
  
  public function getTrafficPercentStrategy()
  {
    return $this->trafficPercentStrategy;
  }
}


class_alias(Rollout::class, 'Google_Service_ServiceManagement_Rollout');
