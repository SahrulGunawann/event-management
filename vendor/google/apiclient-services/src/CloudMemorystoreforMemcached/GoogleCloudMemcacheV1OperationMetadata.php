<?php


namespace Google\Service\CloudMemorystoreforMemcached;

class GoogleCloudMemcacheV1OperationMetadata extends \Google\Model
{
  
  public $apiVersion;
  
  public $cancelRequested;
  
  public $createTime;
  
  public $endTime;
  
  public $statusDetail;
  
  public $target;
  
  public $verb;

  
  public function setApiVersion($apiVersion)
  {
    $this->apiVersion = $apiVersion;
  }
  
  public function getApiVersion()
  {
    return $this->apiVersion;
  }
  
  public function setCancelRequested($cancelRequested)
  {
    $this->cancelRequested = $cancelRequested;
  }
  
  public function getCancelRequested()
  {
    return $this->cancelRequested;
  }
  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setEndTime($endTime)
  {
    $this->endTime = $endTime;
  }
  
  public function getEndTime()
  {
    return $this->endTime;
  }
  
  public function setStatusDetail($statusDetail)
  {
    $this->statusDetail = $statusDetail;
  }
  
  public function getStatusDetail()
  {
    return $this->statusDetail;
  }
  
  public function setTarget($target)
  {
    $this->target = $target;
  }
  
  public function getTarget()
  {
    return $this->target;
  }
  
  public function setVerb($verb)
  {
    $this->verb = $verb;
  }
  
  public function getVerb()
  {
    return $this->verb;
  }
}


class_alias(GoogleCloudMemcacheV1OperationMetadata::class, 'Google_Service_CloudMemorystoreforMemcached_GoogleCloudMemcacheV1OperationMetadata');
