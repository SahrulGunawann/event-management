<?php


namespace Google\Service\Contactcenterinsights;

class GoogleCloudContactcenterinsightsV1AgentCoachingSuggestionAgentCoachingSuggestionEval extends \Google\Model
{
  
  public $actionActionSuggestionEval;
  
  public $sampleResponseEval;

  
  public function setActionActionSuggestionEval($actionActionSuggestionEval)
  {
    $this->actionActionSuggestionEval = $actionActionSuggestionEval;
  }
  
  public function getActionActionSuggestionEval()
  {
    return $this->actionActionSuggestionEval;
  }
  
  public function setSampleResponseEval($sampleResponseEval)
  {
    $this->sampleResponseEval = $sampleResponseEval;
  }
  
  public function getSampleResponseEval()
  {
    return $this->sampleResponseEval;
  }
}


class_alias(GoogleCloudContactcenterinsightsV1AgentCoachingSuggestionAgentCoachingSuggestionEval::class, 'Google_Service_Contactcenterinsights_GoogleCloudContactcenterinsightsV1AgentCoachingSuggestionAgentCoachingSuggestionEval');
