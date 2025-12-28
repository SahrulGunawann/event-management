<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowV2beta1AgentCoachingSuggestion extends \Google\Collection
{
  protected $collection_key = 'sampleResponses';
  protected $agentActionSuggestionsType = GoogleCloudDialogflowV2beta1AgentCoachingSuggestionAgentActionSuggestion::class;
  protected $agentActionSuggestionsDataType = 'array';
  protected $applicableInstructionsType = GoogleCloudDialogflowV2beta1AgentCoachingInstruction::class;
  protected $applicableInstructionsDataType = 'array';
  protected $sampleResponsesType = GoogleCloudDialogflowV2beta1AgentCoachingSuggestionSampleResponse::class;
  protected $sampleResponsesDataType = 'array';

  
  public function setAgentActionSuggestions($agentActionSuggestions)
  {
    $this->agentActionSuggestions = $agentActionSuggestions;
  }
  
  public function getAgentActionSuggestions()
  {
    return $this->agentActionSuggestions;
  }
  
  public function setApplicableInstructions($applicableInstructions)
  {
    $this->applicableInstructions = $applicableInstructions;
  }
  
  public function getApplicableInstructions()
  {
    return $this->applicableInstructions;
  }
  
  public function setSampleResponses($sampleResponses)
  {
    $this->sampleResponses = $sampleResponses;
  }
  
  public function getSampleResponses()
  {
    return $this->sampleResponses;
  }
}


class_alias(GoogleCloudDialogflowV2beta1AgentCoachingSuggestion::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowV2beta1AgentCoachingSuggestion');
