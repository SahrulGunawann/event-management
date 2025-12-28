<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowV2beta1HumanAgentAssistantEvent extends \Google\Collection
{
  protected $collection_key = 'suggestionResults';
  
  public $conversation;
  
  public $participant;
  protected $suggestionResultsType = GoogleCloudDialogflowV2beta1SuggestionResult::class;
  protected $suggestionResultsDataType = 'array';

  
  public function setConversation($conversation)
  {
    $this->conversation = $conversation;
  }
  
  public function getConversation()
  {
    return $this->conversation;
  }
  
  public function setParticipant($participant)
  {
    $this->participant = $participant;
  }
  
  public function getParticipant()
  {
    return $this->participant;
  }
  
  public function setSuggestionResults($suggestionResults)
  {
    $this->suggestionResults = $suggestionResults;
  }
  
  public function getSuggestionResults()
  {
    return $this->suggestionResults;
  }
}


class_alias(GoogleCloudDialogflowV2beta1HumanAgentAssistantEvent::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowV2beta1HumanAgentAssistantEvent');
