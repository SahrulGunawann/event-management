<?php


namespace Google\Service\Firestore;

class WriteResponse extends \Google\Collection
{
  protected $collection_key = 'writeResults';
  
  public $commitTime;
  
  public $streamId;
  
  public $streamToken;
  protected $writeResultsType = WriteResult::class;
  protected $writeResultsDataType = 'array';

  
  public function setCommitTime($commitTime)
  {
    $this->commitTime = $commitTime;
  }
  
  public function getCommitTime()
  {
    return $this->commitTime;
  }
  
  public function setStreamId($streamId)
  {
    $this->streamId = $streamId;
  }
  
  public function getStreamId()
  {
    return $this->streamId;
  }
  
  public function setStreamToken($streamToken)
  {
    $this->streamToken = $streamToken;
  }
  
  public function getStreamToken()
  {
    return $this->streamToken;
  }
  
  public function setWriteResults($writeResults)
  {
    $this->writeResults = $writeResults;
  }
  
  public function getWriteResults()
  {
    return $this->writeResults;
  }
}


class_alias(WriteResponse::class, 'Google_Service_Firestore_WriteResponse');
