<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1betaRankRequest extends \Google\Collection
{
  protected $collection_key = 'records';
  
  public $ignoreRecordDetailsInResponse;
  
  public $model;
  
  public $query;
  protected $recordsType = GoogleCloudDiscoveryengineV1betaRankingRecord::class;
  protected $recordsDataType = 'array';
  
  public $topN;

  
  public function setIgnoreRecordDetailsInResponse($ignoreRecordDetailsInResponse)
  {
    $this->ignoreRecordDetailsInResponse = $ignoreRecordDetailsInResponse;
  }
  
  public function getIgnoreRecordDetailsInResponse()
  {
    return $this->ignoreRecordDetailsInResponse;
  }
  
  public function setModel($model)
  {
    $this->model = $model;
  }
  
  public function getModel()
  {
    return $this->model;
  }
  
  public function setQuery($query)
  {
    $this->query = $query;
  }
  
  public function getQuery()
  {
    return $this->query;
  }
  
  public function setRecords($records)
  {
    $this->records = $records;
  }
  
  public function getRecords()
  {
    return $this->records;
  }
  
  public function setTopN($topN)
  {
    $this->topN = $topN;
  }
  
  public function getTopN()
  {
    return $this->topN;
  }
}


class_alias(GoogleCloudDiscoveryengineV1betaRankRequest::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1betaRankRequest');
