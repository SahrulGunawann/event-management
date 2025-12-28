<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowV2AgentCoachingSuggestionDuplicateCheckResult extends \Google\Collection
{
  protected $collection_key = 'duplicateSuggestions';
  protected $duplicateSuggestionsType = GoogleCloudDialogflowV2AgentCoachingSuggestionDuplicateCheckResultDuplicateSuggestion::class;
  protected $duplicateSuggestionsDataType = 'array';

  
  public function setDuplicateSuggestions($duplicateSuggestions)
  {
    $this->duplicateSuggestions = $duplicateSuggestions;
  }
  
  public function getDuplicateSuggestions()
  {
    return $this->duplicateSuggestions;
  }
}


class_alias(GoogleCloudDialogflowV2AgentCoachingSuggestionDuplicateCheckResult::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowV2AgentCoachingSuggestionDuplicateCheckResult');
