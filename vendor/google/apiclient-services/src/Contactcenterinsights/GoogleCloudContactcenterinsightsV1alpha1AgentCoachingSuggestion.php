<?php


namespace Google\Service\Contactcenterinsights;

class GoogleCloudContactcenterinsightsV1alpha1AgentCoachingSuggestion extends \Google\Collection
{
  protected $collection_key = 'sampleResponses';
  protected $agentActionSuggestionsType = GoogleCloudContactcenterinsightsV1alpha1AgentCoachingSuggestionAgentActionSuggestion::class;
  protected $agentActionSuggestionsDataType = 'array';
  protected $applicableInstructionsType = GoogleCloudContactcenterinsightsV1alpha1AgentCoachingInstruction::class;
  protected $applicableInstructionsDataType = 'array';
  protected $sampleResponsesType = GoogleCloudContactcenterinsightsV1alpha1AgentCoachingSuggestionSampleResponse::class;
  protected $sampleResponsesDataType = 'array';
  protected $suggestionEvalType = GoogleCloudContactcenterinsightsV1alpha1AgentCoachingSuggestionAgentCoachingSuggestionEval::class;
  protected $suggestionEvalDataType = '';
  protected $suggestionReasoningType = GoogleCloudContactcenterinsightsV1alpha1AgentCoachingSuggestionAgentCoachingSuggestionReasoning::class;
  protected $suggestionReasoningDataType = '';

  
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
  
  public function setSuggestionEval(GoogleCloudContactcenterinsightsV1alpha1AgentCoachingSuggestionAgentCoachingSuggestionEval $suggestionEval)
  {
    $this->suggestionEval = $suggestionEval;
  }
  
  public function getSuggestionEval()
  {
    return $this->suggestionEval;
  }
  
  public function setSuggestionReasoning(GoogleCloudContactcenterinsightsV1alpha1AgentCoachingSuggestionAgentCoachingSuggestionReasoning $suggestionReasoning)
  {
    $this->suggestionReasoning = $suggestionReasoning;
  }
  
  public function getSuggestionReasoning()
  {
    return $this->suggestionReasoning;
  }
}


class_alias(GoogleCloudContactcenterinsightsV1alpha1AgentCoachingSuggestion::class, 'Google_Service_Contactcenterinsights_GoogleCloudContactcenterinsightsV1alpha1AgentCoachingSuggestion');
