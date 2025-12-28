<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowV2KnowledgeAssistAnswerSuggestedQuery extends \Google\Model
{
  
  public $queryText;

  
  public function setQueryText($queryText)
  {
    $this->queryText = $queryText;
  }
  
  public function getQueryText()
  {
    return $this->queryText;
  }
}


class_alias(GoogleCloudDialogflowV2KnowledgeAssistAnswerSuggestedQuery::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowV2KnowledgeAssistAnswerSuggestedQuery');
