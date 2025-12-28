<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowV2KnowledgeAssistAnswer extends \Google\Model
{
  
  public $answerRecord;
  protected $suggestedQueryType = GoogleCloudDialogflowV2KnowledgeAssistAnswerSuggestedQuery::class;
  protected $suggestedQueryDataType = '';
  protected $suggestedQueryAnswerType = GoogleCloudDialogflowV2KnowledgeAssistAnswerKnowledgeAnswer::class;
  protected $suggestedQueryAnswerDataType = '';

  
  public function setAnswerRecord($answerRecord)
  {
    $this->answerRecord = $answerRecord;
  }
  
  public function getAnswerRecord()
  {
    return $this->answerRecord;
  }
  
  public function setSuggestedQuery(GoogleCloudDialogflowV2KnowledgeAssistAnswerSuggestedQuery $suggestedQuery)
  {
    $this->suggestedQuery = $suggestedQuery;
  }
  
  public function getSuggestedQuery()
  {
    return $this->suggestedQuery;
  }
  
  public function setSuggestedQueryAnswer(GoogleCloudDialogflowV2KnowledgeAssistAnswerKnowledgeAnswer $suggestedQueryAnswer)
  {
    $this->suggestedQueryAnswer = $suggestedQueryAnswer;
  }
  
  public function getSuggestedQueryAnswer()
  {
    return $this->suggestedQueryAnswer;
  }
}


class_alias(GoogleCloudDialogflowV2KnowledgeAssistAnswer::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowV2KnowledgeAssistAnswer');
