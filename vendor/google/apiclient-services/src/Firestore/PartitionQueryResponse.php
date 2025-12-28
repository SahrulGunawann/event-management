<?php


namespace Google\Service\Firestore;

class PartitionQueryResponse extends \Google\Collection
{
  protected $collection_key = 'partitions';
  
  public $nextPageToken;
  protected $partitionsType = Cursor::class;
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


class_alias(PartitionQueryResponse::class, 'Google_Service_Firestore_PartitionQueryResponse');
