<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowV2ImportConversationDataOperationResponse extends \Google\Model
{
  
  public $conversationDataset;
  
  public $importCount;

  
  public function setConversationDataset($conversationDataset)
  {
    $this->conversationDataset = $conversationDataset;
  }
  
  public function getConversationDataset()
  {
    return $this->conversationDataset;
  }
  
  public function setImportCount($importCount)
  {
    $this->importCount = $importCount;
  }
  
  public function getImportCount()
  {
    return $this->importCount;
  }
}


class_alias(GoogleCloudDialogflowV2ImportConversationDataOperationResponse::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowV2ImportConversationDataOperationResponse');
