<?php


namespace Google\Service\Dataproc;

class StageShuffleReadMetrics extends \Google\Model
{
  
  public $bytesRead;
  
  public $fetchWaitTimeMillis;
  
  public $localBlocksFetched;
  
  public $localBytesRead;
  
  public $recordsRead;
  
  public $remoteBlocksFetched;
  
  public $remoteBytesRead;
  
  public $remoteBytesReadToDisk;
  
  public $remoteReqsDuration;
  protected $stageShufflePushReadMetricsType = StageShufflePushReadMetrics::class;
  protected $stageShufflePushReadMetricsDataType = '';

  
  public function setBytesRead($bytesRead)
  {
    $this->bytesRead = $bytesRead;
  }
  
  public function getBytesRead()
  {
    return $this->bytesRead;
  }
  
  public function setFetchWaitTimeMillis($fetchWaitTimeMillis)
  {
    $this->fetchWaitTimeMillis = $fetchWaitTimeMillis;
  }
  
  public function getFetchWaitTimeMillis()
  {
    return $this->fetchWaitTimeMillis;
  }
  
  public function setLocalBlocksFetched($localBlocksFetched)
  {
    $this->localBlocksFetched = $localBlocksFetched;
  }
  
  public function getLocalBlocksFetched()
  {
    return $this->localBlocksFetched;
  }
  
  public function setLocalBytesRead($localBytesRead)
  {
    $this->localBytesRead = $localBytesRead;
  }
  
  public function getLocalBytesRead()
  {
    return $this->localBytesRead;
  }
  
  public function setRecordsRead($recordsRead)
  {
    $this->recordsRead = $recordsRead;
  }
  
  public function getRecordsRead()
  {
    return $this->recordsRead;
  }
  
  public function setRemoteBlocksFetched($remoteBlocksFetched)
  {
    $this->remoteBlocksFetched = $remoteBlocksFetched;
  }
  
  public function getRemoteBlocksFetched()
  {
    return $this->remoteBlocksFetched;
  }
  
  public function setRemoteBytesRead($remoteBytesRead)
  {
    $this->remoteBytesRead = $remoteBytesRead;
  }
  
  public function getRemoteBytesRead()
  {
    return $this->remoteBytesRead;
  }
  
  public function setRemoteBytesReadToDisk($remoteBytesReadToDisk)
  {
    $this->remoteBytesReadToDisk = $remoteBytesReadToDisk;
  }
  
  public function getRemoteBytesReadToDisk()
  {
    return $this->remoteBytesReadToDisk;
  }
  
  public function setRemoteReqsDuration($remoteReqsDuration)
  {
    $this->remoteReqsDuration = $remoteReqsDuration;
  }
  
  public function getRemoteReqsDuration()
  {
    return $this->remoteReqsDuration;
  }
  
  public function setStageShufflePushReadMetrics(StageShufflePushReadMetrics $stageShufflePushReadMetrics)
  {
    $this->stageShufflePushReadMetrics = $stageShufflePushReadMetrics;
  }
  
  public function getStageShufflePushReadMetrics()
  {
    return $this->stageShufflePushReadMetrics;
  }
}


class_alias(StageShuffleReadMetrics::class, 'Google_Service_Dataproc_StageShuffleReadMetrics');
