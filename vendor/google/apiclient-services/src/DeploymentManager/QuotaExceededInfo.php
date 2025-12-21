<?php


namespace Google\Service\DeploymentManager;

class QuotaExceededInfo extends \Google\Model
{
  
  public const ROLLOUT_STATUS_ROLLOUT_STATUS_UNSPECIFIED = 'ROLLOUT_STATUS_UNSPECIFIED';
  
  public const ROLLOUT_STATUS_IN_PROGRESS = 'IN_PROGRESS';
  
  public $dimensions;
  
  public $futureLimit;
  
  public $limit;
  
  public $limitName;
  
  public $metricName;
  
  public $rolloutStatus;

  
  public function setDimensions($dimensions)
  {
    $this->dimensions = $dimensions;
  }
  
  public function getDimensions()
  {
    return $this->dimensions;
  }
  public function setFutureLimit($futureLimit)
  {
    $this->futureLimit = $futureLimit;
  }
  public function getFutureLimit()
  {
    return $this->futureLimit;
  }
  public function setLimit($limit)
  {
    $this->limit = $limit;
  }
  public function getLimit()
  {
    return $this->limit;
  }
  
  public function setLimitName($limitName)
  {
    $this->limitName = $limitName;
  }
  
  public function getLimitName()
  {
    return $this->limitName;
  }
  
  public function setMetricName($metricName)
  {
    $this->metricName = $metricName;
  }
  
  public function getMetricName()
  {
    return $this->metricName;
  }
  
  public function setRolloutStatus($rolloutStatus)
  {
    $this->rolloutStatus = $rolloutStatus;
  }
  
  public function getRolloutStatus()
  {
    return $this->rolloutStatus;
  }
}


class_alias(QuotaExceededInfo::class, 'Google_Service_DeploymentManager_QuotaExceededInfo');
