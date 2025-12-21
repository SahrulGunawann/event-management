<?php


namespace Google\Service\RapidMigrationAssessment;

class ListCollectorsResponse extends \Google\Collection
{
  protected $collection_key = 'unreachable';
  protected $collectorsType = Collector::class;
  protected $collectorsDataType = 'array';
  
  public $nextPageToken;
  
  public $unreachable;

  
  public function setCollectors($collectors)
  {
    $this->collectors = $collectors;
  }
  
  public function getCollectors()
  {
    return $this->collectors;
  }
  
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
}


class_alias(ListCollectorsResponse::class, 'Google_Service_RapidMigrationAssessment_ListCollectorsResponse');
