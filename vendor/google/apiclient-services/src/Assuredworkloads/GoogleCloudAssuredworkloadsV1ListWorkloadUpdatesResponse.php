<?php


namespace Google\Service\Assuredworkloads;

class GoogleCloudAssuredworkloadsV1ListWorkloadUpdatesResponse extends \Google\Collection
{
  protected $collection_key = 'workloadUpdates';
  
  public $nextPageToken;
  protected $workloadUpdatesType = GoogleCloudAssuredworkloadsV1WorkloadUpdate::class;
  protected $workloadUpdatesDataType = 'array';

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setWorkloadUpdates($workloadUpdates)
  {
    $this->workloadUpdates = $workloadUpdates;
  }
  
  public function getWorkloadUpdates()
  {
    return $this->workloadUpdates;
  }
}


class_alias(GoogleCloudAssuredworkloadsV1ListWorkloadUpdatesResponse::class, 'Google_Service_Assuredworkloads_GoogleCloudAssuredworkloadsV1ListWorkloadUpdatesResponse');
