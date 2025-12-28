<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowCxV3GenericKnowledgeOperationMetadata extends \Google\Model
{
  
  public $state;

  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
}


class_alias(GoogleCloudDialogflowCxV3GenericKnowledgeOperationMetadata::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowCxV3GenericKnowledgeOperationMetadata');
