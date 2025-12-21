<?php


namespace Google\Service\Assuredworkloads;

class GoogleCloudAssuredworkloadsV1ListWorkloadsResponse extends \Google\Collection
{
  protected $collection_key = 'workloads';
  
  public $nextPageToken;
  protected $workloadsType = GoogleCloudAssuredworkloadsV1Workload::class;
  protected $workloadsDataType = 'array';

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setWorkloads($workloads)
  {
    $this->workloads = $workloads;
  }
  
  public function getWorkloads()
  {
    return $this->workloads;
  }
}


class_alias(GoogleCloudAssuredworkloadsV1ListWorkloadsResponse::class, 'Google_Service_Assuredworkloads_GoogleCloudAssuredworkloadsV1ListWorkloadsResponse');
