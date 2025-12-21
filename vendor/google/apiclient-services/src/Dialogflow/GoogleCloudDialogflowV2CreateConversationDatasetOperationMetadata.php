<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowV2CreateConversationDatasetOperationMetadata extends \Google\Model
{
  
  public $conversationDataset;

  
  public function setConversationDataset($conversationDataset)
  {
    $this->conversationDataset = $conversationDataset;
  }
  
  public function getConversationDataset()
  {
    return $this->conversationDataset;
  }
}


class_alias(GoogleCloudDialogflowV2CreateConversationDatasetOperationMetadata::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowV2CreateConversationDatasetOperationMetadata');
