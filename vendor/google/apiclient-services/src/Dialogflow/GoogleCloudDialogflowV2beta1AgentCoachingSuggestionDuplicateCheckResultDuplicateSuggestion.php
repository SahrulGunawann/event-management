<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowV2beta1AgentCoachingSuggestionDuplicateCheckResultDuplicateSuggestion extends \Google\Model
{
  
  public $answerRecord;
  
  public $similarityScore;
  protected $sourcesType = GoogleCloudDialogflowV2beta1AgentCoachingSuggestionSources::class;
  protected $sourcesDataType = '';
  
  public $suggestionIndex;

  
  public function setAnswerRecord($answerRecord)
  {
    $this->answerRecord = $answerRecord;
  }
  
  public function getAnswerRecord()
  {
    return $this->answerRecord;
  }
  
  public function setSimilarityScore($similarityScore)
  {
    $this->similarityScore = $similarityScore;
  }
  
  public function getSimilarityScore()
  {
    return $this->similarityScore;
  }
  
  public function setSources(GoogleCloudDialogflowV2beta1AgentCoachingSuggestionSources $sources)
  {
    $this->sources = $sources;
  }
  
  public function getSources()
  {
    return $this->sources;
  }
  
  public function setSuggestionIndex($suggestionIndex)
  {
    $this->suggestionIndex = $suggestionIndex;
  }
  
  public function getSuggestionIndex()
  {
    return $this->suggestionIndex;
  }
}


class_alias(GoogleCloudDialogflowV2beta1AgentCoachingSuggestionDuplicateCheckResultDuplicateSuggestion::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowV2beta1AgentCoachingSuggestionDuplicateCheckResultDuplicateSuggestion');
