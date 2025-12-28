<?php


namespace Google\Service\Document;

class GoogleCloudDocumentaiV1beta3ReviewDocumentOperationMetadata extends \Google\Model
{
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_RUNNING = 'RUNNING';
  
  public const STATE_CANCELLING = 'CANCELLING';
  
  public const STATE_SUCCEEDED = 'SUCCEEDED';
  
  public const STATE_FAILED = 'FAILED';
  
  public const STATE_CANCELLED = 'CANCELLED';
  protected $commonMetadataType = GoogleCloudDocumentaiV1beta3CommonOperationMetadata::class;
  protected $commonMetadataDataType = '';
  
  public $createTime;
  
  public $questionId;
  
  public $state;
  
  public $stateMessage;
  
  public $updateTime;

  
  public function setCommonMetadata(GoogleCloudDocumentaiV1beta3CommonOperationMetadata $commonMetadata)
  {
    $this->commonMetadata = $commonMetadata;
  }
  
  public function getCommonMetadata()
  {
    return $this->commonMetadata;
  }
  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setQuestionId($questionId)
  {
    $this->questionId = $questionId;
  }
  
  public function getQuestionId()
  {
    return $this->questionId;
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


class_alias(GoogleCloudDocumentaiV1beta3ReviewDocumentOperationMetadata::class, 'Google_Service_Document_GoogleCloudDocumentaiV1beta3ReviewDocumentOperationMetadata');
