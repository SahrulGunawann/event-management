<?php


namespace Google\Service\Datastream;

class ListStreamsResponse extends \Google\Collection
{
  protected $collection_key = 'unreachable';
  
  public $nextPageToken;
  protected $streamsType = Stream::class;
  protected $streamsDataType = 'array';
  
  public $unreachable;

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setStreams($streams)
  {
    $this->streams = $streams;
  }
  
  public function getStreams()
  {
    return $this->streams;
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


class_alias(ListStreamsResponse::class, 'Google_Service_Datastream_ListStreamsResponse');
