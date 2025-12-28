<?php


namespace Google\Service\CloudIdentity;

class DynamicGroupMetadata extends \Google\Collection
{
  protected $collection_key = 'queries';
  protected $queriesType = DynamicGroupQuery::class;
  protected $queriesDataType = 'array';
  protected $statusType = DynamicGroupStatus::class;
  protected $statusDataType = '';

  
  public function setQueries($queries)
  {
    $this->queries = $queries;
  }
  
  public function getQueries()
  {
    return $this->queries;
  }
  
  public function setStatus(DynamicGroupStatus $status)
  {
    $this->status = $status;
  }
  
  public function getStatus()
  {
    return $this->status;
  }
}


class_alias(DynamicGroupMetadata::class, 'Google_Service_CloudIdentity_DynamicGroupMetadata');
