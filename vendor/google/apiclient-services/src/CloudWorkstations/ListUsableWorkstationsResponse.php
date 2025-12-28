<?php


namespace Google\Service\CloudWorkstations;

class ListUsableWorkstationsResponse extends \Google\Collection
{
  protected $collection_key = 'workstations';
  
  public $nextPageToken;
  
  public $unreachable;
  protected $workstationsType = Workstation::class;
  protected $workstationsDataType = 'array';

  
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
  
  public function setWorkstations($workstations)
  {
    $this->workstations = $workstations;
  }
  
  public function getWorkstations()
  {
    return $this->workstations;
  }
}


class_alias(ListUsableWorkstationsResponse::class, 'Google_Service_CloudWorkstations_ListUsableWorkstationsResponse');
