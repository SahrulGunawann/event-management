<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1GenericOperationMetadata extends \Google\Collection
{
  protected $collection_key = 'partialFailures';
  
  public $createTime;
  protected $partialFailuresType = GoogleRpcStatus::class;
  protected $partialFailuresDataType = 'array';
  
  public $updateTime;

  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setPartialFailures($partialFailures)
  {
    $this->partialFailures = $partialFailures;
  }
  
  public function getPartialFailures()
  {
    return $this->partialFailures;
  }
  
  public function setUpdateTime($updateTime)
  {
    $this->updateTime = $updateTime;
  }
  
  public function getUpdateTime()
  {
    return $this->updateTime;
  }
}


class_alias(GoogleCloudAiplatformV1GenericOperationMetadata::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1GenericOperationMetadata');
