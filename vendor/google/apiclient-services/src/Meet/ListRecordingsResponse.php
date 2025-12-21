<?php


namespace Google\Service\Meet;

class ListRecordingsResponse extends \Google\Collection
{
  protected $collection_key = 'recordings';
  
  public $nextPageToken;
  protected $recordingsType = Recording::class;
  protected $recordingsDataType = 'array';

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setRecordings($recordings)
  {
    $this->recordings = $recordings;
  }
  
  public function getRecordings()
  {
    return $this->recordings;
  }
}


class_alias(ListRecordingsResponse::class, 'Google_Service_Meet_ListRecordingsResponse');
