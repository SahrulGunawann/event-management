<?php


namespace Google\Service\Spanner;

class BatchWriteResponse extends \Google\Collection
{
  protected $collection_key = 'indexes';
  
  public $commitTimestamp;
  
  public $indexes;
  protected $statusType = Status::class;
  protected $statusDataType = '';

  
  public function setCommitTimestamp($commitTimestamp)
  {
    $this->commitTimestamp = $commitTimestamp;
  }
  
  public function getCommitTimestamp()
  {
    return $this->commitTimestamp;
  }
  
  public function setIndexes($indexes)
  {
    $this->indexes = $indexes;
  }
  
  public function getIndexes()
  {
    return $this->indexes;
  }
  
  public function setStatus(Status $status)
  {
    $this->status = $status;
  }
  
  public function getStatus()
  {
    return $this->status;
  }
}


class_alias(BatchWriteResponse::class, 'Google_Service_Spanner_BatchWriteResponse');
