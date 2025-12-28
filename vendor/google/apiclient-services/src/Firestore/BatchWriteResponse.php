<?php


namespace Google\Service\Firestore;

class BatchWriteResponse extends \Google\Collection
{
  protected $collection_key = 'writeResults';
  protected $statusType = Status::class;
  protected $statusDataType = 'array';
  protected $writeResultsType = WriteResult::class;
  protected $writeResultsDataType = 'array';

  
  public function setStatus($status)
  {
    $this->status = $status;
  }
  
  public function getStatus()
  {
    return $this->status;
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


class_alias(BatchWriteResponse::class, 'Google_Service_Firestore_BatchWriteResponse');
