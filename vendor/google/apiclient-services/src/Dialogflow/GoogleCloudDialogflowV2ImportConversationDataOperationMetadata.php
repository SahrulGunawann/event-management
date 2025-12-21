<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowV2ImportConversationDataOperationMetadata extends \Google\Collection
{
  protected $collection_key = 'partialFailures';
  
  public $conversationDataset;
  
  public $createTime;
  protected $partialFailuresType = GoogleRpcStatus::class;
  protected $partialFailuresDataType = 'array';

  
  public function setConversationDataset($conversationDataset)
  {
    $this->conversationDataset = $conversationDataset;
  }
  
  public function getConversationDataset()
  {
    return $this->conversationDataset;
  }
  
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
}


class_alias(GoogleCloudDialogflowV2ImportConversationDataOperationMetadata::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowV2ImportConversationDataOperationMetadata');
