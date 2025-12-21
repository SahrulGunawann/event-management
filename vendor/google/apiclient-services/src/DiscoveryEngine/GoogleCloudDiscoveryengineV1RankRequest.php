<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1RankRequest extends \Google\Collection
{
  protected $collection_key = 'records';
  
  public $ignoreRecordDetailsInResponse;
  
  public $model;
  
  public $query;
  protected $recordsType = GoogleCloudDiscoveryengineV1RankingRecord::class;
  protected $recordsDataType = 'array';
  
  public $topN;
  
  public $userLabels;

  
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
  
  public function setUserLabels($userLabels)
  {
    $this->userLabels = $userLabels;
  }
  
  public function getUserLabels()
  {
    return $this->userLabels;
  }
}


class_alias(GoogleCloudDiscoveryengineV1RankRequest::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1RankRequest');
