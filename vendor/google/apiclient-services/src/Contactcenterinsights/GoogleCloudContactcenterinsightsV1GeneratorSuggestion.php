<?php


namespace Google\Service\Contactcenterinsights;

class GoogleCloudContactcenterinsightsV1GeneratorSuggestion extends \Google\Model
{
  protected $agentCoachingSuggestionType = GoogleCloudContactcenterinsightsV1AgentCoachingSuggestion::class;
  protected $agentCoachingSuggestionDataType = '';
  protected $freeFormSuggestionType = GoogleCloudContactcenterinsightsV1FreeFormSuggestion::class;
  protected $freeFormSuggestionDataType = '';
  protected $summarySuggestionType = GoogleCloudContactcenterinsightsV1SummarySuggestion::class;
  protected $summarySuggestionDataType = '';

  
  public function setAgentCoachingSuggestion(GoogleCloudContactcenterinsightsV1AgentCoachingSuggestion $agentCoachingSuggestion)
  {
    $this->agentCoachingSuggestion = $agentCoachingSuggestion;
  }
  
  public function getAgentCoachingSuggestion()
  {
    return $this->agentCoachingSuggestion;
  }
  
  public function setFreeFormSuggestion(GoogleCloudContactcenterinsightsV1FreeFormSuggestion $freeFormSuggestion)
  {
    $this->freeFormSuggestion = $freeFormSuggestion;
  }
  
  public function getFreeFormSuggestion()
  {
    return $this->freeFormSuggestion;
  }
  
  public function setSummarySuggestion(GoogleCloudContactcenterinsightsV1SummarySuggestion $summarySuggestion)
  {
    $this->summarySuggestion = $summarySuggestion;
  }
  
  public function getSummarySuggestion()
  {
    return $this->summarySuggestion;
  }
}


class_alias(GoogleCloudContactcenterinsightsV1GeneratorSuggestion::class, 'Google_Service_Contactcenterinsights_GoogleCloudContactcenterinsightsV1GeneratorSuggestion');
