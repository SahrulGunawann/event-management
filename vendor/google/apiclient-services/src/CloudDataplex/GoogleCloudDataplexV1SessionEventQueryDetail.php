<?php


namespace Google\Service\CloudDataplex;

class GoogleCloudDataplexV1SessionEventQueryDetail extends \Google\Model
{
  
  public const ENGINE_ENGINE_UNSPECIFIED = 'ENGINE_UNSPECIFIED';
  
  public const ENGINE_SPARK_SQL = 'SPARK_SQL';
  
  public const ENGINE_BIGQUERY = 'BIGQUERY';
  
  public $dataProcessedBytes;
  
  public $duration;
  
  public $engine;
  
  public $queryId;
  
  public $queryText;
  
  public $resultSizeBytes;

  
  public function setDataProcessedBytes($dataProcessedBytes)
  {
    $this->dataProcessedBytes = $dataProcessedBytes;
  }
  
  public function getDataProcessedBytes()
  {
    return $this->dataProcessedBytes;
  }
  
  public function setDuration($duration)
  {
    $this->duration = $duration;
  }
  
  public function getDuration()
  {
    return $this->duration;
  }
  
  public function setEngine($engine)
  {
    $this->engine = $engine;
  }
  
  public function getEngine()
  {
    return $this->engine;
  }
  
  public function setQueryId($queryId)
  {
    $this->queryId = $queryId;
  }
  
  public function getQueryId()
  {
    return $this->queryId;
  }
  
  public function setQueryText($queryText)
  {
    $this->queryText = $queryText;
  }
  
  public function getQueryText()
  {
    return $this->queryText;
  }
  
  public function setResultSizeBytes($resultSizeBytes)
  {
    $this->resultSizeBytes = $resultSizeBytes;
  }
  
  public function getResultSizeBytes()
  {
    return $this->resultSizeBytes;
  }
}


class_alias(GoogleCloudDataplexV1SessionEventQueryDetail::class, 'Google_Service_CloudDataplex_GoogleCloudDataplexV1SessionEventQueryDetail');
