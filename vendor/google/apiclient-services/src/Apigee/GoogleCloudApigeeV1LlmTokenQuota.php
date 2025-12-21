<?php


namespace Google\Service\Apigee;

class GoogleCloudApigeeV1LlmTokenQuota extends \Google\Model
{
  
  public $interval;
  
  public $limit;
  
  public $timeUnit;

  
  public function setInterval($interval)
  {
    $this->interval = $interval;
  }
  
  public function getInterval()
  {
    return $this->interval;
  }
  
  public function setLimit($limit)
  {
    $this->limit = $limit;
  }
  
  public function getLimit()
  {
    return $this->limit;
  }
  
  public function setTimeUnit($timeUnit)
  {
    $this->timeUnit = $timeUnit;
  }
  
  public function getTimeUnit()
  {
    return $this->timeUnit;
  }
}


class_alias(GoogleCloudApigeeV1LlmTokenQuota::class, 'Google_Service_Apigee_GoogleCloudApigeeV1LlmTokenQuota');
