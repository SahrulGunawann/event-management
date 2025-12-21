<?php


namespace Google\Service\Monitoring;

class ListServiceLevelObjectivesResponse extends \Google\Collection
{
  protected $collection_key = 'serviceLevelObjectives';
  
  public $nextPageToken;
  protected $serviceLevelObjectivesType = ServiceLevelObjective::class;
  protected $serviceLevelObjectivesDataType = 'array';

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setServiceLevelObjectives($serviceLevelObjectives)
  {
    $this->serviceLevelObjectives = $serviceLevelObjectives;
  }
  
  public function getServiceLevelObjectives()
  {
    return $this->serviceLevelObjectives;
  }
}


class_alias(ListServiceLevelObjectivesResponse::class, 'Google_Service_Monitoring_ListServiceLevelObjectivesResponse');
