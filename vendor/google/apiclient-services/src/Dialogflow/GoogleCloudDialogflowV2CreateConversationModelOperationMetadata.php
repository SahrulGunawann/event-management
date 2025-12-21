<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowV2CreateConversationModelOperationMetadata extends \Google\Model
{
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_PENDING = 'PENDING';
  
  public const STATE_SUCCEEDED = 'SUCCEEDED';
  
  public const STATE_FAILED = 'FAILED';
  
  public const STATE_CANCELLED = 'CANCELLED';
  
  public const STATE_CANCELLING = 'CANCELLING';
  
  public const STATE_TRAINING = 'TRAINING';
  
  public $conversationModel;
  
  public $createTime;
  
  public $doneTime;
  
  public $state;

  
  public function setConversationModel($conversationModel)
  {
    $this->conversationModel = $conversationModel;
  }
  
  public function getConversationModel()
  {
    return $this->conversationModel;
  }
  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setDoneTime($doneTime)
  {
    $this->doneTime = $doneTime;
  }
  
  public function getDoneTime()
  {
    return $this->doneTime;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
}


class_alias(GoogleCloudDialogflowV2CreateConversationModelOperationMetadata::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowV2CreateConversationModelOperationMetadata');
