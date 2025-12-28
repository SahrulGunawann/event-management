<?php


namespace Google\Service\Datastream;

class ListStreamObjectsResponse extends \Google\Collection
{
  protected $collection_key = 'streamObjects';
  
  public $nextPageToken;
  protected $streamObjectsType = StreamObject::class;
  protected $streamObjectsDataType = 'array';

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setStreamObjects($streamObjects)
  {
    $this->streamObjects = $streamObjects;
  }
  
  public function getStreamObjects()
  {
    return $this->streamObjects;
  }
}


class_alias(ListStreamObjectsResponse::class, 'Google_Service_Datastream_ListStreamObjectsResponse');
