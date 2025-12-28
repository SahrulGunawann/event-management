<?php


namespace Google\Service\Meet;

class ListTranscriptEntriesResponse extends \Google\Collection
{
  protected $collection_key = 'transcriptEntries';
  
  public $nextPageToken;
  protected $transcriptEntriesType = TranscriptEntry::class;
  protected $transcriptEntriesDataType = 'array';

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setTranscriptEntries($transcriptEntries)
  {
    $this->transcriptEntries = $transcriptEntries;
  }
  
  public function getTranscriptEntries()
  {
    return $this->transcriptEntries;
  }
}


class_alias(ListTranscriptEntriesResponse::class, 'Google_Service_Meet_ListTranscriptEntriesResponse');
