<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowV2beta1DialogflowAssistAnswer extends \Google\Model
{
  
  public $answerRecord;
  protected $intentSuggestionType = GoogleCloudDialogflowV2beta1IntentSuggestion::class;
  protected $intentSuggestionDataType = '';
  protected $queryResultType = GoogleCloudDialogflowV2beta1QueryResult::class;
  protected $queryResultDataType = '';

  
  public function setAnswerRecord($answerRecord)
  {
    $this->answerRecord = $answerRecord;
  }
  
  public function getAnswerRecord()
  {
    return $this->answerRecord;
  }
  
  public function setIntentSuggestion(GoogleCloudDialogflowV2beta1IntentSuggestion $intentSuggestion)
  {
    $this->intentSuggestion = $intentSuggestion;
  }
  
  public function getIntentSuggestion()
  {
    return $this->intentSuggestion;
  }
  
  public function setQueryResult(GoogleCloudDialogflowV2beta1QueryResult $queryResult)
  {
    $this->queryResult = $queryResult;
  }
  
  public function getQueryResult()
  {
    return $this->queryResult;
  }
}


class_alias(GoogleCloudDialogflowV2beta1DialogflowAssistAnswer::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowV2beta1DialogflowAssistAnswer');
