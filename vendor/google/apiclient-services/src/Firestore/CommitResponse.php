<?php


namespace Google\Service\Firestore;

class CommitResponse extends \Google\Collection
{
  protected $collection_key = 'writeResults';
  
  public $commitTime;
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
  
  public function setWriteResults($writeResults)
  {
    $this->writeResults = $writeResults;
  }
  
  public function getWriteResults()
  {
    return $this->writeResults;
  }
}


class_alias(CommitResponse::class, 'Google_Service_Firestore_CommitResponse');
