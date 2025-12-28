<?php


namespace Google\Service\Dataproc;

class ShufflePushReadQuantileMetrics extends \Google\Model
{
  protected $corruptMergedBlockChunksType = Quantiles::class;
  protected $corruptMergedBlockChunksDataType = '';
  protected $localMergedBlocksFetchedType = Quantiles::class;
  protected $localMergedBlocksFetchedDataType = '';
  protected $localMergedBytesReadType = Quantiles::class;
  protected $localMergedBytesReadDataType = '';
  protected $localMergedChunksFetchedType = Quantiles::class;
  protected $localMergedChunksFetchedDataType = '';
  protected $mergedFetchFallbackCountType = Quantiles::class;
  protected $mergedFetchFallbackCountDataType = '';
  protected $remoteMergedBlocksFetchedType = Quantiles::class;
  protected $remoteMergedBlocksFetchedDataType = '';
  protected $remoteMergedBytesReadType = Quantiles::class;
  protected $remoteMergedBytesReadDataType = '';
  protected $remoteMergedChunksFetchedType = Quantiles::class;
  protected $remoteMergedChunksFetchedDataType = '';
  protected $remoteMergedReqsDurationType = Quantiles::class;
  protected $remoteMergedReqsDurationDataType = '';

  
  public function setCorruptMergedBlockChunks(Quantiles $corruptMergedBlockChunks)
  {
    $this->corruptMergedBlockChunks = $corruptMergedBlockChunks;
  }
  
  public function getCorruptMergedBlockChunks()
  {
    return $this->corruptMergedBlockChunks;
  }
  
  public function setLocalMergedBlocksFetched(Quantiles $localMergedBlocksFetched)
  {
    $this->localMergedBlocksFetched = $localMergedBlocksFetched;
  }
  
  public function getLocalMergedBlocksFetched()
  {
    return $this->localMergedBlocksFetched;
  }
  
  public function setLocalMergedBytesRead(Quantiles $localMergedBytesRead)
  {
    $this->localMergedBytesRead = $localMergedBytesRead;
  }
  
  public function getLocalMergedBytesRead()
  {
    return $this->localMergedBytesRead;
  }
  
  public function setLocalMergedChunksFetched(Quantiles $localMergedChunksFetched)
  {
    $this->localMergedChunksFetched = $localMergedChunksFetched;
  }
  
  public function getLocalMergedChunksFetched()
  {
    return $this->localMergedChunksFetched;
  }
  
  public function setMergedFetchFallbackCount(Quantiles $mergedFetchFallbackCount)
  {
    $this->mergedFetchFallbackCount = $mergedFetchFallbackCount;
  }
  
  public function getMergedFetchFallbackCount()
  {
    return $this->mergedFetchFallbackCount;
  }
  
  public function setRemoteMergedBlocksFetched(Quantiles $remoteMergedBlocksFetched)
  {
    $this->remoteMergedBlocksFetched = $remoteMergedBlocksFetched;
  }
  
  public function getRemoteMergedBlocksFetched()
  {
    return $this->remoteMergedBlocksFetched;
  }
  
  public function setRemoteMergedBytesRead(Quantiles $remoteMergedBytesRead)
  {
    $this->remoteMergedBytesRead = $remoteMergedBytesRead;
  }
  
  public function getRemoteMergedBytesRead()
  {
    return $this->remoteMergedBytesRead;
  }
  
  public function setRemoteMergedChunksFetched(Quantiles $remoteMergedChunksFetched)
  {
    $this->remoteMergedChunksFetched = $remoteMergedChunksFetched;
  }
  
  public function getRemoteMergedChunksFetched()
  {
    return $this->remoteMergedChunksFetched;
  }
  
  public function setRemoteMergedReqsDuration(Quantiles $remoteMergedReqsDuration)
  {
    $this->remoteMergedReqsDuration = $remoteMergedReqsDuration;
  }
  
  public function getRemoteMergedReqsDuration()
  {
    return $this->remoteMergedReqsDuration;
  }
}


class_alias(ShufflePushReadQuantileMetrics::class, 'Google_Service_Dataproc_ShufflePushReadQuantileMetrics');
