<?php


namespace Google\Service\CloudWorkstations;

class ListUsableWorkstationConfigsResponse extends \Google\Collection
{
  protected $collection_key = 'workstationConfigs';
  
  public $nextPageToken;
  
  public $unreachable;
  protected $workstationConfigsType = WorkstationConfig::class;
  protected $workstationConfigsDataType = 'array';

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setUnreachable($unreachable)
  {
    $this->unreachable = $unreachable;
  }
  
  public function getUnreachable()
  {
    return $this->unreachable;
  }
  
  public function setWorkstationConfigs($workstationConfigs)
  {
    $this->workstationConfigs = $workstationConfigs;
  }
  
  public function getWorkstationConfigs()
  {
    return $this->workstationConfigs;
  }
}


class_alias(ListUsableWorkstationConfigsResponse::class, 'Google_Service_CloudWorkstations_ListUsableWorkstationConfigsResponse');
