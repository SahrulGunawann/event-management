<?php


namespace Google\Service\DoubleClickBidManager;

class Query extends \Google\Model
{
  protected $metadataType = QueryMetadata::class;
  protected $metadataDataType = '';
  protected $paramsType = Parameters::class;
  protected $paramsDataType = '';
  
  public $queryId;
  protected $scheduleType = QuerySchedule::class;
  protected $scheduleDataType = '';

  
  public function setMetadata(QueryMetadata $metadata)
  {
    $this->metadata = $metadata;
  }
  
  public function getMetadata()
  {
    return $this->metadata;
  }
  
  public function setParams(Parameters $params)
  {
    $this->params = $params;
  }
  
  public function getParams()
  {
    return $this->params;
  }
  
  public function setQueryId($queryId)
  {
    $this->queryId = $queryId;
  }
  
  public function getQueryId()
  {
    return $this->queryId;
  }
  
  public function setSchedule(QuerySchedule $schedule)
  {
    $this->schedule = $schedule;
  }
  
  public function getSchedule()
  {
    return $this->schedule;
  }
}


class_alias(Query::class, 'Google_Service_DoubleClickBidManager_Query');
