<?php


namespace Google\Service\Contactcenterinsights;

class GoogleCloudContactcenterinsightsV1GetKnowledgeAssistResponseSuggestedQuery extends \Google\Model
{
  
  public $queryText;
  
  public $score;

  
  public function setQueryText($queryText)
  {
    $this->queryText = $queryText;
  }
  
  public function getQueryText()
  {
    return $this->queryText;
  }
  
  public function setScore($score)
  {
    $this->score = $score;
  }
  
  public function getScore()
  {
    return $this->score;
  }
}


class_alias(GoogleCloudContactcenterinsightsV1GetKnowledgeAssistResponseSuggestedQuery::class, 'Google_Service_Contactcenterinsights_GoogleCloudContactcenterinsightsV1GetKnowledgeAssistResponseSuggestedQuery');
