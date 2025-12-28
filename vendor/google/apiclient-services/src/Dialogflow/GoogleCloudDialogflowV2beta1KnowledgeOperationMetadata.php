<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowV2beta1KnowledgeOperationMetadata extends \Google\Model
{
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_PENDING = 'PENDING';
  
  public const STATE_RUNNING = 'RUNNING';
  
  public const STATE_DONE = 'DONE';
  
  public $doneTime;
  protected $exportOperationMetadataType = GoogleCloudDialogflowV2beta1ExportOperationMetadata::class;
  protected $exportOperationMetadataDataType = '';
  
  public $knowledgeBase;
  
  public $state;

  
  public function setDoneTime($doneTime)
  {
    $this->doneTime = $doneTime;
  }
  
  public function getDoneTime()
  {
    return $this->doneTime;
  }
  
  public function setExportOperationMetadata(GoogleCloudDialogflowV2beta1ExportOperationMetadata $exportOperationMetadata)
  {
    $this->exportOperationMetadata = $exportOperationMetadata;
  }
  
  public function getExportOperationMetadata()
  {
    return $this->exportOperationMetadata;
  }
  
  public function setKnowledgeBase($knowledgeBase)
  {
    $this->knowledgeBase = $knowledgeBase;
  }
  
  public function getKnowledgeBase()
  {
    return $this->knowledgeBase;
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


class_alias(GoogleCloudDialogflowV2beta1KnowledgeOperationMetadata::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowV2beta1KnowledgeOperationMetadata');
