<?php


namespace Google\Service\Dataproc;

class ListBatchesResponse extends \Google\Collection
{
  protected $collection_key = 'unreachable';
  protected $batchesType = Batch::class;
  protected $batchesDataType = 'array';
  
  public $nextPageToken;
  
  public $unreachable;

  
  public function setBatches($batches)
  {
    $this->batches = $batches;
  }
  
  public function getBatches()
  {
    return $this->batches;
  }
  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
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


class_alias(ListBatchesResponse::class, 'Google_Service_Dataproc_ListBatchesResponse');
