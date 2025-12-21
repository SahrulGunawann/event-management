<?php


namespace Google\Service\CloudComposer;

class ListWorkloadsResponse extends \Google\Collection
{
  protected $collection_key = 'workloads';
  
  public $nextPageToken;
  protected $workloadsType = ComposerWorkload::class;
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


class_alias(ListWorkloadsResponse::class, 'Google_Service_CloudComposer_ListWorkloadsResponse');
