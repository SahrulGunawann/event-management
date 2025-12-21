<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowV2beta1AgentCoachingSuggestionSources extends \Google\Collection
{
  protected $collection_key = 'instructionIndexes';
  
  public $instructionIndexes;

  
  public function setInstructionIndexes($instructionIndexes)
  {
    $this->instructionIndexes = $instructionIndexes;
  }
  
  public function getInstructionIndexes()
  {
    return $this->instructionIndexes;
  }
}


class_alias(GoogleCloudDialogflowV2beta1AgentCoachingSuggestionSources::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowV2beta1AgentCoachingSuggestionSources');
