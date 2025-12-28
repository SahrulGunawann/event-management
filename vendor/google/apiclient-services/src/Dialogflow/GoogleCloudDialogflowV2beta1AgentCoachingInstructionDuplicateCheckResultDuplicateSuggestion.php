<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowV2beta1AgentCoachingInstructionDuplicateCheckResultDuplicateSuggestion extends \Google\Model
{
  
  public $answerRecord;
  
  public $similarityScore;
  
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
  
  public function setSuggestionIndex($suggestionIndex)
  {
    $this->suggestionIndex = $suggestionIndex;
  }
  
  public function getSuggestionIndex()
  {
    return $this->suggestionIndex;
  }
}


class_alias(GoogleCloudDialogflowV2beta1AgentCoachingInstructionDuplicateCheckResultDuplicateSuggestion::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowV2beta1AgentCoachingInstructionDuplicateCheckResultDuplicateSuggestion');
