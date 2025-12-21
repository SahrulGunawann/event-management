<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowV3alpha1GenericKnowledgeOperationMetadata extends \Google\Model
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


class_alias(GoogleCloudDialogflowV3alpha1GenericKnowledgeOperationMetadata::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowV3alpha1GenericKnowledgeOperationMetadata');
