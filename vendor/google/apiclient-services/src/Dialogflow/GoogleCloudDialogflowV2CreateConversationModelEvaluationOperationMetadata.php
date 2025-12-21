<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowV2CreateConversationModelEvaluationOperationMetadata extends \Google\Model
{
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_INITIALIZING = 'INITIALIZING';
  
  public const STATE_RUNNING = 'RUNNING';
  
  public const STATE_CANCELLED = 'CANCELLED';
  
  public const STATE_SUCCEEDED = 'SUCCEEDED';
  
  public const STATE_FAILED = 'FAILED';
  
  public $conversationModel;
  
  public $conversationModelEvaluation;
  
  public $createTime;
  
  public $state;

  
  public function setConversationModel($conversationModel)
  {
    $this->conversationModel = $conversationModel;
  }
  
  public function getConversationModel()
  {
    return $this->conversationModel;
  }
  
  public function setConversationModelEvaluation($conversationModelEvaluation)
  {
    $this->conversationModelEvaluation = $conversationModelEvaluation;
  }
  
  public function getConversationModelEvaluation()
  {
    return $this->conversationModelEvaluation;
  }
  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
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


class_alias(GoogleCloudDialogflowV2CreateConversationModelEvaluationOperationMetadata::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowV2CreateConversationModelEvaluationOperationMetadata');
