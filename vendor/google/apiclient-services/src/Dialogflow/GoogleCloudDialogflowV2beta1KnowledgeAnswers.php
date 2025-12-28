<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowV2beta1KnowledgeAnswers extends \Google\Collection
{
  protected $collection_key = 'answers';
  protected $answersType = GoogleCloudDialogflowV2beta1KnowledgeAnswersAnswer::class;
  protected $answersDataType = 'array';

  
  public function setAnswers($answers)
  {
    $this->answers = $answers;
  }
  
  public function getAnswers()
  {
    return $this->answers;
  }
}


class_alias(GoogleCloudDialogflowV2beta1KnowledgeAnswers::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowV2beta1KnowledgeAnswers');
