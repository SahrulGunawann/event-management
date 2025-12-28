<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1betaTrainCustomModelRequestGcsTrainingInput extends \Google\Model
{
  
  public $corpusDataPath;
  
  public $queryDataPath;
  
  public $testDataPath;
  
  public $trainDataPath;

  
  public function setCorpusDataPath($corpusDataPath)
  {
    $this->corpusDataPath = $corpusDataPath;
  }
  
  public function getCorpusDataPath()
  {
    return $this->corpusDataPath;
  }
  
  public function setQueryDataPath($queryDataPath)
  {
    $this->queryDataPath = $queryDataPath;
  }
  
  public function getQueryDataPath()
  {
    return $this->queryDataPath;
  }
  
  public function setTestDataPath($testDataPath)
  {
    $this->testDataPath = $testDataPath;
  }
  
  public function getTestDataPath()
  {
    return $this->testDataPath;
  }
  
  public function setTrainDataPath($trainDataPath)
  {
    $this->trainDataPath = $trainDataPath;
  }
  
  public function getTrainDataPath()
  {
    return $this->trainDataPath;
  }
}


class_alias(GoogleCloudDiscoveryengineV1betaTrainCustomModelRequestGcsTrainingInput::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1betaTrainCustomModelRequestGcsTrainingInput');
