<?php


namespace Google\Service\DataFusion;

class OperationMetadata extends \Google\Model
{
  
  public $additionalStatus;
  
  public $apiVersion;
  
  public $createTime;
  
  public $endTime;
  
  public $requestedCancellation;
  
  public $statusDetail;
  
  public $target;
  
  public $verb;

  
  public function setAdditionalStatus($additionalStatus)
  {
    $this->additionalStatus = $additionalStatus;
  }
  
  public function getAdditionalStatus()
  {
    return $this->additionalStatus;
  }
  
  public function setApiVersion($apiVersion)
  {
    $this->apiVersion = $apiVersion;
  }
  
  public function getApiVersion()
  {
    return $this->apiVersion;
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
  
  public function setRequestedCancellation($requestedCancellation)
  {
    $this->requestedCancellation = $requestedCancellation;
  }
  
  public function getRequestedCancellation()
  {
    return $this->requestedCancellation;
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


class_alias(OperationMetadata::class, 'Google_Service_DataFusion_OperationMetadata');
