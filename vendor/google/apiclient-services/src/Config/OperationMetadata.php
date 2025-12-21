<?php


namespace Google\Service\Config;

class OperationMetadata extends \Google\Model
{
  
  public $apiVersion;
  
  public $createTime;
  protected $deploymentMetadataType = DeploymentOperationMetadata::class;
  protected $deploymentMetadataDataType = '';
  
  public $endTime;
  protected $previewMetadataType = PreviewOperationMetadata::class;
  protected $previewMetadataDataType = '';
  
  public $requestedCancellation;
  
  public $statusMessage;
  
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
  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setDeploymentMetadata(DeploymentOperationMetadata $deploymentMetadata)
  {
    $this->deploymentMetadata = $deploymentMetadata;
  }
  
  public function getDeploymentMetadata()
  {
    return $this->deploymentMetadata;
  }
  
  public function setEndTime($endTime)
  {
    $this->endTime = $endTime;
  }
  
  public function getEndTime()
  {
    return $this->endTime;
  }
  
  public function setPreviewMetadata(PreviewOperationMetadata $previewMetadata)
  {
    $this->previewMetadata = $previewMetadata;
  }
  
  public function getPreviewMetadata()
  {
    return $this->previewMetadata;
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
  
  public function setVerb($verb)
  {
    $this->verb = $verb;
  }
  
  public function getVerb()
  {
    return $this->verb;
  }
}


class_alias(OperationMetadata::class, 'Google_Service_Config_OperationMetadata');
