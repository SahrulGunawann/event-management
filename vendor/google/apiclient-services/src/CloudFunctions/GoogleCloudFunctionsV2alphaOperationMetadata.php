<?php


namespace Google\Service\CloudFunctions;

class GoogleCloudFunctionsV2alphaOperationMetadata extends \Google\Collection
{
  protected $collection_key = 'stages';
  
  public $apiVersion;
  
  public $buildName;
  
  public $cancelRequested;
  
  public $createTime;
  
  public $endTime;
  
  public $operationType;
  
  public $requestResource;
  
  public $sourceToken;
  protected $stagesType = GoogleCloudFunctionsV2alphaStage::class;
  protected $stagesDataType = 'array';
  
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
  
  public function setBuildName($buildName)
  {
    $this->buildName = $buildName;
  }
  
  public function getBuildName()
  {
    return $this->buildName;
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
  
  public function setOperationType($operationType)
  {
    $this->operationType = $operationType;
  }
  
  public function getOperationType()
  {
    return $this->operationType;
  }
  
  public function setRequestResource($requestResource)
  {
    $this->requestResource = $requestResource;
  }
  
  public function getRequestResource()
  {
    return $this->requestResource;
  }
  
  public function setSourceToken($sourceToken)
  {
    $this->sourceToken = $sourceToken;
  }
  
  public function getSourceToken()
  {
    return $this->sourceToken;
  }
  
  public function setStages($stages)
  {
    $this->stages = $stages;
  }
  
  public function getStages()
  {
    return $this->stages;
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


class_alias(GoogleCloudFunctionsV2alphaOperationMetadata::class, 'Google_Service_CloudFunctions_GoogleCloudFunctionsV2alphaOperationMetadata');
