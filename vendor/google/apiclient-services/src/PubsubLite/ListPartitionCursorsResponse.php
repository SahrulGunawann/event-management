<?php


namespace Google\Service\PubsubLite;

class ListPartitionCursorsResponse extends \Google\Collection
{
  protected $collection_key = 'partitionCursors';
  
  public $nextPageToken;
  protected $partitionCursorsType = PartitionCursor::class;
  protected $partitionCursorsDataType = 'array';

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setPartitionCursors($partitionCursors)
  {
    $this->partitionCursors = $partitionCursors;
  }
  
  public function getPartitionCursors()
  {
    return $this->partitionCursors;
  }
}


class_alias(ListPartitionCursorsResponse::class, 'Google_Service_PubsubLite_ListPartitionCursorsResponse');
