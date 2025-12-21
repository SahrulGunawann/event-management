<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowV2UndeployConversationModelOperationMetadata extends \Google\Model
{
  
  public $conversationModel;
  
  public $createTime;
  
  public $doneTime;

  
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
}


class_alias(GoogleCloudDialogflowV2UndeployConversationModelOperationMetadata::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowV2UndeployConversationModelOperationMetadata');
