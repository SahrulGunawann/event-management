<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1SessionTurn extends \Google\Model
{
  
  public $answer;
  protected $detailedAnswerType = GoogleCloudDiscoveryengineV1Answer::class;
  protected $detailedAnswerDataType = '';
  protected $detailedAssistAnswerType = GoogleCloudDiscoveryengineV1AssistAnswer::class;
  protected $detailedAssistAnswerDataType = '';
  protected $queryType = GoogleCloudDiscoveryengineV1Query::class;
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
  
  public function setDetailedAnswer(GoogleCloudDiscoveryengineV1Answer $detailedAnswer)
  {
    $this->detailedAnswer = $detailedAnswer;
  }
  
  public function getDetailedAnswer()
  {
    return $this->detailedAnswer;
  }
  
  public function setDetailedAssistAnswer(GoogleCloudDiscoveryengineV1AssistAnswer $detailedAssistAnswer)
  {
    $this->detailedAssistAnswer = $detailedAssistAnswer;
  }
  
  public function getDetailedAssistAnswer()
  {
    return $this->detailedAssistAnswer;
  }
  
  public function setQuery(GoogleCloudDiscoveryengineV1Query $query)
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


class_alias(GoogleCloudDiscoveryengineV1SessionTurn::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1SessionTurn');
