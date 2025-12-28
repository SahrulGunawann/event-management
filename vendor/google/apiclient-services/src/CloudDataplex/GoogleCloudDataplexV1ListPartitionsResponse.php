<?php


namespace Google\Service\CloudDataplex;

class GoogleCloudDataplexV1ListPartitionsResponse extends \Google\Collection
{
  protected $collection_key = 'partitions';
  
  public $nextPageToken;
  protected $partitionsType = GoogleCloudDataplexV1Partition::class;
  protected $partitionsDataType = 'array';

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setPartitions($partitions)
  {
    $this->partitions = $partitions;
  }
  
  public function getPartitions()
  {
    return $this->partitions;
  }
}


class_alias(GoogleCloudDataplexV1ListPartitionsResponse::class, 'Google_Service_CloudDataplex_GoogleCloudDataplexV1ListPartitionsResponse');
