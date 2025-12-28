<?php


namespace Google\Service\GKEOnPrem;

class OperationMetadata extends \Google\Model
{
  
  public const TYPE_OPERATION_TYPE_UNSPECIFIED = 'OPERATION_TYPE_UNSPECIFIED';
  
  public const TYPE_CREATE = 'CREATE';
  
  public const TYPE_DELETE = 'DELETE';
  
  public const TYPE_UPDATE = 'UPDATE';
  
  public const TYPE_UPGRADE = 'UPGRADE';
  
  public const TYPE_PLATFORM_UPGRADE = 'PLATFORM_UPGRADE';
  
  public $apiVersion;
  
  public $controlPlaneDisconnected;
  
  public $createTime;
  
  public $endTime;
  protected $progressType = OperationProgress::class;
  protected $progressDataType = '';
  
  public $requestedCancellation;
  
  public $statusMessage;
  
  public $target;
  
  public $type;
  
  public $verb;

  
  public function setApiVersion($apiVersion)
  {
    $this->apiVersion = $apiVersion;
  }
  
  public function getApiVersion()
  {
    return $this->apiVersion;
  }
  
  public function setControlPlaneDisconnected($controlPlaneDisconnected)
  {
    $this->controlPlaneDisconnected = $controlPlaneDisconnected;
  }
  
  public function getControlPlaneDisconnected()
  {
    return $this->controlPlaneDisconnected;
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
  
  public function setProgress(OperationProgress $progress)
  {
    $this->progress = $progress;
  }
  
  public function getProgress()
  {
    return $this->progress;
  }
  
  public function setRequestedCancellation($requestedCancellation)
  {
    $this->requestedCancellation = $requestedCancellation;
  }
  
  public function getRequestedCancellation()
  {
    return $this->requestedCancellation;
  }
  
  public function setStatusMessage($statusMessage)
  {
    $this->statusMessage = $statusMessage;
  }
  
  public function getStatusMessage()
  {
    return $this->statusMessage;
  }
  
  public function setTarget($target)
  {
    $this->target = $target;
  }
  
  public function getTarget()
  {
    return $this->target;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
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


class_alias(OperationMetadata::class, 'Google_Service_GKEOnPrem_OperationMetadata');
