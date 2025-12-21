<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowV2AgentCoachingInstructionDuplicateCheckResult extends \Google\Collection
{
  protected $collection_key = 'duplicateSuggestions';
  protected $duplicateSuggestionsType = GoogleCloudDialogflowV2AgentCoachingInstructionDuplicateCheckResultDuplicateSuggestion::class;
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


class_alias(GoogleCloudDialogflowV2AgentCoachingInstructionDuplicateCheckResult::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowV2AgentCoachingInstructionDuplicateCheckResult');
