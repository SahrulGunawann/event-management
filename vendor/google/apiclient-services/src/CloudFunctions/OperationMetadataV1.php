<?php


namespace Google\Service\CloudFunctions;

class OperationMetadataV1 extends \Google\Model
{
  
  public const TYPE_OPERATION_UNSPECIFIED = 'OPERATION_UNSPECIFIED';
  
  public const TYPE_CREATE_FUNCTION = 'CREATE_FUNCTION';
  
  public const TYPE_UPDATE_FUNCTION = 'UPDATE_FUNCTION';
  
  public const TYPE_DELETE_FUNCTION = 'DELETE_FUNCTION';
  
  public $buildId;
  
  public $buildName;
  
  public $request;
  
  public $sourceToken;
  
  public $target;
  
  public $type;
  
  public $updateTime;
  
  public $versionId;

  
  public function setBuildId($buildId)
  {
    $this->buildId = $buildId;
  }
  
  public function getBuildId()
  {
    return $this->buildId;
  }
  
  public function setBuildName($buildName)
  {
    $this->buildName = $buildName;
  }
  
  public function getBuildName()
  {
    return $this->buildName;
  }
  
  public function setRequest($request)
  {
    $this->request = $request;
  }
  
  public function getRequest()
  {
    return $this->request;
  }
  
  public function setSourceToken($sourceToken)
  {
    $this->sourceToken = $sourceToken;
  }
  
  public function getSourceToken()
  {
    return $this->sourceToken;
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
  
  public function setUpdateTime($updateTime)
  {
    $this->updateTime = $updateTime;
  }
  
  public function getUpdateTime()
  {
    return $this->updateTime;
  }
  
  public function setVersionId($versionId)
  {
    $this->versionId = $versionId;
  }
  
  public function getVersionId()
  {
    return $this->versionId;
  }
}


class_alias(OperationMetadataV1::class, 'Google_Service_CloudFunctions_OperationMetadataV1');
