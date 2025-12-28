<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1betaSessionTurn extends \Google\Model
{
  
  public $answer;
  protected $queryType = GoogleCloudDiscoveryengineV1betaQuery::class;
  protected $queryDataType = '';

  
  public function setAnswer($answer)
  {
    $this->answer = $answer;
  }
  
  public function getAnswer()
  {
    return $this->answer;
  }
  
  public function setQuery(GoogleCloudDiscoveryengineV1betaQuery $query)
  {
    $this->query = $query;
  }
  
  public function getQuery()
  {
    return $this->query;
  }
}


class_alias(GoogleCloudDiscoveryengineV1betaSessionTurn::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1betaSessionTurn');
