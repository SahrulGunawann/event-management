<?php


namespace Google\Service\Meet;

class ListTranscriptsResponse extends \Google\Collection
{
  protected $collection_key = 'transcripts';
  
  public $nextPageToken;
  protected $transcriptsType = Transcript::class;
  protected $transcriptsDataType = 'array';

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setTranscripts($transcripts)
  {
    $this->transcripts = $transcripts;
  }
  
  public function getTranscripts()
  {
    return $this->transcripts;
  }
}


class_alias(ListTranscriptsResponse::class, 'Google_Service_Meet_ListTranscriptsResponse');
