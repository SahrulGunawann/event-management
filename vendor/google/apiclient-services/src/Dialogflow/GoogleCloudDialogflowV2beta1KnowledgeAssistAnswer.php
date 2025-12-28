<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowV2beta1KnowledgeAssistAnswer extends \Google\Model
{
  
  public $answerRecord;
  protected $suggestedQueryType = GoogleCloudDialogflowV2beta1KnowledgeAssistAnswerSuggestedQuery::class;
  protected $suggestedQueryDataType = '';
  protected $suggestedQueryAnswerType = GoogleCloudDialogflowV2beta1KnowledgeAssistAnswerKnowledgeAnswer::class;
  protected $suggestedQueryAnswerDataType = '';

  
  public function setAnswerRecord($answerRecord)
  {
    $this->answerRecord = $answerRecord;
  }
  
  public function getAnswerRecord()
  {
    return $this->answerRecord;
  }
  
  public function setSuggestedQuery(GoogleCloudDialogflowV2beta1KnowledgeAssistAnswerSuggestedQuery $suggestedQuery)
  {
    $this->suggestedQuery = $suggestedQuery;
  }
  
  public function getSuggestedQuery()
  {
    return $this->suggestedQuery;
  }
  
  public function setSuggestedQueryAnswer(GoogleCloudDialogflowV2beta1KnowledgeAssistAnswerKnowledgeAnswer $suggestedQueryAnswer)
  {
    $this->suggestedQueryAnswer = $suggestedQueryAnswer;
  }
  
  public function getSuggestedQueryAnswer()
  {
    return $this->suggestedQueryAnswer;
  }
}


class_alias(GoogleCloudDialogflowV2beta1KnowledgeAssistAnswer::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowV2beta1KnowledgeAssistAnswer');
