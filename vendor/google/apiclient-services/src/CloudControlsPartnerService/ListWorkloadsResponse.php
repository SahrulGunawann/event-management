<?php


namespace Google\Service\CloudControlsPartnerService;

class ListWorkloadsResponse extends \Google\Collection
{
  protected $collection_key = 'workloads';
  
  public $nextPageToken;
  
  public $unreachable;
  protected $workloadsType = Workload::class;
  protected $workloadsDataType = 'array';

  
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
  
  public function setWorkloads($workloads)
  {
    $this->workloads = $workloads;
  }
  
  public function getWorkloads()
  {
    return $this->workloads;
  }
}


class_alias(ListWorkloadsResponse::class, 'Google_Service_CloudControlsPartnerService_ListWorkloadsResponse');
