<?php


namespace Google\Service\Document;

class GoogleCloudDocumentaiV1alpha1CommonOperationMetadata extends \Google\Model
{
  
  public $createTime;
  
  public $resource;
  
  public $state;
  
  public $stateMessage;
  
  public $updateTime;

  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setResource($resource)
  {
    $this->resource = $resource;
  }
  
  public function getResource()
  {
    return $this->resource;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
  
  public function setStateMessage($stateMessage)
  {
    $this->stateMessage = $stateMessage;
  }
  
  public function getStateMessage()
  {
    return $this->stateMessage;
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


class_alias(GoogleCloudDocumentaiV1alpha1CommonOperationMetadata::class, 'Google_Service_Document_GoogleCloudDocumentaiV1alpha1CommonOperationMetadata');
