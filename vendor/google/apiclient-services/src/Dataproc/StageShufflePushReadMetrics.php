<?php


namespace Google\Service\Dataproc;

class StageShufflePushReadMetrics extends \Google\Model
{
  
  public $corruptMergedBlockChunks;
  
  public $localMergedBlocksFetched;
  
  public $localMergedBytesRead;
  
  public $localMergedChunksFetched;
  
  public $mergedFetchFallbackCount;
  
  public $remoteMergedBlocksFetched;
  
  public $remoteMergedBytesRead;
  
  public $remoteMergedChunksFetched;
  
  public $remoteMergedReqsDuration;

  
  public function setCorruptMergedBlockChunks($corruptMergedBlockChunks)
  {
    $this->corruptMergedBlockChunks = $corruptMergedBlockChunks;
  }
  
  public function getCorruptMergedBlockChunks()
  {
    return $this->corruptMergedBlockChunks;
  }
  
  public function setLocalMergedBlocksFetched($localMergedBlocksFetched)
  {
    $this->localMergedBlocksFetched = $localMergedBlocksFetched;
  }
  
  public function getLocalMergedBlocksFetched()
  {
    return $this->localMergedBlocksFetched;
  }
  
  public function setLocalMergedBytesRead($localMergedBytesRead)
  {
    $this->localMergedBytesRead = $localMergedBytesRead;
  }
  
  public function getLocalMergedBytesRead()
  {
    return $this->localMergedBytesRead;
  }
  
  public function setLocalMergedChunksFetched($localMergedChunksFetched)
  {
    $this->localMergedChunksFetched = $localMergedChunksFetched;
  }
  
  public function getLocalMergedChunksFetched()
  {
    return $this->localMergedChunksFetched;
  }
  
  public function setMergedFetchFallbackCount($mergedFetchFallbackCount)
  {
    $this->mergedFetchFallbackCount = $mergedFetchFallbackCount;
  }
  
  public function getMergedFetchFallbackCount()
  {
    return $this->mergedFetchFallbackCount;
  }
  
  public function setRemoteMergedBlocksFetched($remoteMergedBlocksFetched)
  {
    $this->remoteMergedBlocksFetched = $remoteMergedBlocksFetched;
  }
  
  public function getRemoteMergedBlocksFetched()
  {
    return $this->remoteMergedBlocksFetched;
  }
  
  public function setRemoteMergedBytesRead($remoteMergedBytesRead)
  {
    $this->remoteMergedBytesRead = $remoteMergedBytesRead;
  }
  
  public function getRemoteMergedBytesRead()
  {
    return $this->remoteMergedBytesRead;
  }
  
  public function setRemoteMergedChunksFetched($remoteMergedChunksFetched)
  {
    $this->remoteMergedChunksFetched = $remoteMergedChunksFetched;
  }
  
  public function getRemoteMergedChunksFetched()
  {
    return $this->remoteMergedChunksFetched;
  }
  
  public function setRemoteMergedReqsDuration($remoteMergedReqsDuration)
  {
    $this->remoteMergedReqsDuration = $remoteMergedReqsDuration;
  }
  
  public function getRemoteMergedReqsDuration()
  {
    return $this->remoteMergedReqsDuration;
  }
}


class_alias(StageShufflePushReadMetrics::class, 'Google_Service_Dataproc_StageShufflePushReadMetrics');
