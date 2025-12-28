<?php


namespace Google\Service\Document;

class GoogleCloudDocumentaiV1beta3BatchProcessMetadata extends \Google\Collection
{
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_WAITING = 'WAITING';
  
  public const STATE_RUNNING = 'RUNNING';
  
  public const STATE_SUCCEEDED = 'SUCCEEDED';
  
  public const STATE_CANCELLING = 'CANCELLING';
  
  public const STATE_CANCELLED = 'CANCELLED';
  
  public const STATE_FAILED = 'FAILED';
  protected $collection_key = 'individualProcessStatuses';
  
  public $createTime;
  protected $individualProcessStatusesType = GoogleCloudDocumentaiV1beta3BatchProcessMetadataIndividualProcessStatus::class;
  protected $individualProcessStatusesDataType = 'array';
  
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
  
  public function setIndividualProcessStatuses($individualProcessStatuses)
  {
    $this->individualProcessStatuses = $individualProcessStatuses;
  }
  
  public function getIndividualProcessStatuses()
  {
    return $this->individualProcessStatuses;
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


class_alias(GoogleCloudDocumentaiV1beta3BatchProcessMetadata::class, 'Google_Service_Document_GoogleCloudDocumentaiV1beta3BatchProcessMetadata');
