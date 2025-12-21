<?php


namespace Google\Service\Dataproc;

class ShuffleReadQuantileMetrics extends \Google\Model
{
  protected $fetchWaitTimeMillisType = Quantiles::class;
  protected $fetchWaitTimeMillisDataType = '';
  protected $localBlocksFetchedType = Quantiles::class;
  protected $localBlocksFetchedDataType = '';
  protected $readBytesType = Quantiles::class;
  protected $readBytesDataType = '';
  protected $readRecordsType = Quantiles::class;
  protected $readRecordsDataType = '';
  protected $remoteBlocksFetchedType = Quantiles::class;
  protected $remoteBlocksFetchedDataType = '';
  protected $remoteBytesReadType = Quantiles::class;
  protected $remoteBytesReadDataType = '';
  protected $remoteBytesReadToDiskType = Quantiles::class;
  protected $remoteBytesReadToDiskDataType = '';
  protected $remoteReqsDurationType = Quantiles::class;
  protected $remoteReqsDurationDataType = '';
  protected $shufflePushReadMetricsType = ShufflePushReadQuantileMetrics::class;
  protected $shufflePushReadMetricsDataType = '';
  protected $totalBlocksFetchedType = Quantiles::class;
  protected $totalBlocksFetchedDataType = '';

  
  public function setFetchWaitTimeMillis(Quantiles $fetchWaitTimeMillis)
  {
    $this->fetchWaitTimeMillis = $fetchWaitTimeMillis;
  }
  
  public function getFetchWaitTimeMillis()
  {
    return $this->fetchWaitTimeMillis;
  }
  
  public function setLocalBlocksFetched(Quantiles $localBlocksFetched)
  {
    $this->localBlocksFetched = $localBlocksFetched;
  }
  
  public function getLocalBlocksFetched()
  {
    return $this->localBlocksFetched;
  }
  
  public function setReadBytes(Quantiles $readBytes)
  {
    $this->readBytes = $readBytes;
  }
  
  public function getReadBytes()
  {
    return $this->readBytes;
  }
  
  public function setReadRecords(Quantiles $readRecords)
  {
    $this->readRecords = $readRecords;
  }
  
  public function getReadRecords()
  {
    return $this->readRecords;
  }
  
  public function setRemoteBlocksFetched(Quantiles $remoteBlocksFetched)
  {
    $this->remoteBlocksFetched = $remoteBlocksFetched;
  }
  
  public function getRemoteBlocksFetched()
  {
    return $this->remoteBlocksFetched;
  }
  
  public function setRemoteBytesRead(Quantiles $remoteBytesRead)
  {
    $this->remoteBytesRead = $remoteBytesRead;
  }
  
  public function getRemoteBytesRead()
  {
    return $this->remoteBytesRead;
  }
  
  public function setRemoteBytesReadToDisk(Quantiles $remoteBytesReadToDisk)
  {
    $this->remoteBytesReadToDisk = $remoteBytesReadToDisk;
  }
  
  public function getRemoteBytesReadToDisk()
  {
    return $this->remoteBytesReadToDisk;
  }
  
  public function setRemoteReqsDuration(Quantiles $remoteReqsDuration)
  {
    $this->remoteReqsDuration = $remoteReqsDuration;
  }
  
  public function getRemoteReqsDuration()
  {
    return $this->remoteReqsDuration;
  }
  
  public function setShufflePushReadMetrics(ShufflePushReadQuantileMetrics $shufflePushReadMetrics)
  {
    $this->shufflePushReadMetrics = $shufflePushReadMetrics;
  }
  
  public function getShufflePushReadMetrics()
  {
    return $this->shufflePushReadMetrics;
  }
  
  public function setTotalBlocksFetched(Quantiles $totalBlocksFetched)
  {
    $this->totalBlocksFetched = $totalBlocksFetched;
  }
  
  public function getTotalBlocksFetched()
  {
    return $this->totalBlocksFetched;
  }
}


class_alias(ShuffleReadQuantileMetrics::class, 'Google_Service_Dataproc_ShuffleReadQuantileMetrics');
