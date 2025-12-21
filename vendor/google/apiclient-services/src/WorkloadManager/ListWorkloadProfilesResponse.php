<?php


namespace Google\Service\WorkloadManager;

class ListWorkloadProfilesResponse extends \Google\Collection
{
  protected $collection_key = 'workloadOverviews';
  
  public $nextPageToken;
  
  public $unreachable;
  protected $workloadOverviewsType = WorkloadProfileOverview::class;
  protected $workloadOverviewsDataType = 'array';

  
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
  
  public function setWorkloadOverviews($workloadOverviews)
  {
    $this->workloadOverviews = $workloadOverviews;
  }
  
  public function getWorkloadOverviews()
  {
    return $this->workloadOverviews;
  }
}


class_alias(ListWorkloadProfilesResponse::class, 'Google_Service_WorkloadManager_ListWorkloadProfilesResponse');
