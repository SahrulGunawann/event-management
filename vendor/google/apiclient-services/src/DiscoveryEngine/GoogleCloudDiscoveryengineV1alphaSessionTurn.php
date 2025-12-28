<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1alphaSessionTurn extends \Google\Model
{
  
  public $answer;
  protected $detailedAnswerType = GoogleCloudDiscoveryengineV1alphaAnswer::class;
  protected $detailedAnswerDataType = '';
  protected $detailedAssistAnswerType = GoogleCloudDiscoveryengineV1alphaAssistAnswer::class;
  protected $detailedAssistAnswerDataType = '';
  protected $queryType = GoogleCloudDiscoveryengineV1alphaQuery::class;
  protected $queryDataType = '';
  
  public $queryConfig;

  
  public function setAnswer($answer)
  {
    $this->answer = $answer;
  }
  
  public function getAnswer()
  {
    return $this->answer;
  }
  
  public function setDetailedAnswer(GoogleCloudDiscoveryengineV1alphaAnswer $detailedAnswer)
  {
    $this->detailedAnswer = $detailedAnswer;
  }
  
  public function getDetailedAnswer()
  {
    return $this->detailedAnswer;
  }
  
  public function setDetailedAssistAnswer(GoogleCloudDiscoveryengineV1alphaAssistAnswer $detailedAssistAnswer)
  {
    $this->detailedAssistAnswer = $detailedAssistAnswer;
  }
  
  public function getDetailedAssistAnswer()
  {
    return $this->detailedAssistAnswer;
  }
  
  public function setQuery(GoogleCloudDiscoveryengineV1alphaQuery $query)
  {
    $this->query = $query;
  }
  
  public function getQuery()
  {
    return $this->query;
  }
  
  public function setQueryConfig($queryConfig)
  {
    $this->queryConfig = $queryConfig;
  }
  
  public function getQueryConfig()
  {
    return $this->queryConfig;
  }
}


class_alias(GoogleCloudDiscoveryengineV1alphaSessionTurn::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1alphaSessionTurn');
