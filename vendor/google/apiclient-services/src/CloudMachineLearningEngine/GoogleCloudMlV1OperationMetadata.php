<?php


namespace Google\Service\CloudMachineLearningEngine;

class GoogleCloudMlV1OperationMetadata extends \Google\Model
{
  
  public const OPERATION_TYPE_OPERATION_TYPE_UNSPECIFIED = 'OPERATION_TYPE_UNSPECIFIED';
  
  public const OPERATION_TYPE_CREATE_VERSION = 'CREATE_VERSION';
  
  public const OPERATION_TYPE_DELETE_VERSION = 'DELETE_VERSION';
  
  public const OPERATION_TYPE_DELETE_MODEL = 'DELETE_MODEL';
  
  public const OPERATION_TYPE_UPDATE_MODEL = 'UPDATE_MODEL';
  
  public const OPERATION_TYPE_UPDATE_VERSION = 'UPDATE_VERSION';
  
  public const OPERATION_TYPE_UPDATE_CONFIG = 'UPDATE_CONFIG';
  
  public $createTime;
  
  public $endTime;
  
  public $isCancellationRequested;
  
  public $labels;
  
  public $modelName;
  
  public $operationType;
  
  public $projectNumber;
  
  public $startTime;
  protected $versionType = GoogleCloudMlV1Version::class;
  protected $versionDataType = '';

  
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
  
  public function setIsCancellationRequested($isCancellationRequested)
  {
    $this->isCancellationRequested = $isCancellationRequested;
  }
  
  public function getIsCancellationRequested()
  {
    return $this->isCancellationRequested;
  }
  
  public function setLabels($labels)
  {
    $this->labels = $labels;
  }
  
  public function getLabels()
  {
    return $this->labels;
  }
  
  public function setModelName($modelName)
  {
    $this->modelName = $modelName;
  }
  
  public function getModelName()
  {
    return $this->modelName;
  }
  
  public function setOperationType($operationType)
  {
    $this->operationType = $operationType;
  }
  
  public function getOperationType()
  {
    return $this->operationType;
  }
  
  public function setProjectNumber($projectNumber)
  {
    $this->projectNumber = $projectNumber;
  }
  
  public function getProjectNumber()
  {
    return $this->projectNumber;
  }
  
  public function setStartTime($startTime)
  {
    $this->startTime = $startTime;
  }
  
  public function getStartTime()
  {
    return $this->startTime;
  }
  
  public function setVersion(GoogleCloudMlV1Version $version)
  {
    $this->version = $version;
  }
  
  public function getVersion()
  {
    return $this->version;
  }
}


class_alias(GoogleCloudMlV1OperationMetadata::class, 'Google_Service_CloudMachineLearningEngine_GoogleCloudMlV1OperationMetadata');
