<?php


namespace Google\Service\Baremetalsolution;

class ListSnapshotSchedulePoliciesResponse extends \Google\Collection
{
  protected $collection_key = 'snapshotSchedulePolicies';
  
  public $nextPageToken;
  protected $snapshotSchedulePoliciesType = SnapshotSchedulePolicy::class;
  protected $snapshotSchedulePoliciesDataType = 'array';

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setSnapshotSchedulePolicies($snapshotSchedulePolicies)
  {
    $this->snapshotSchedulePolicies = $snapshotSchedulePolicies;
  }
  
  public function getSnapshotSchedulePolicies()
  {
    return $this->snapshotSchedulePolicies;
  }
}


class_alias(ListSnapshotSchedulePoliciesResponse::class, 'Google_Service_Baremetalsolution_ListSnapshotSchedulePoliciesResponse');
