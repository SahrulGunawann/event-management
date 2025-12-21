<?php


namespace Google\Service\Dataproc;

class StageShuffleWriteMetrics extends \Google\Model
{
  
  public $bytesWritten;
  
  public $recordsWritten;
  
  public $writeTimeNanos;

  
  public function setBytesWritten($bytesWritten)
  {
    $this->bytesWritten = $bytesWritten;
  }
  
  public function getBytesWritten()
  {
    return $this->bytesWritten;
  }
  
  public function setRecordsWritten($recordsWritten)
  {
    $this->recordsWritten = $recordsWritten;
  }
  
  public function getRecordsWritten()
  {
    return $this->recordsWritten;
  }
  
  public function setWriteTimeNanos($writeTimeNanos)
  {
    $this->writeTimeNanos = $writeTimeNanos;
  }
  
  public function getWriteTimeNanos()
  {
    return $this->writeTimeNanos;
  }
}


class_alias(StageShuffleWriteMetrics::class, 'Google_Service_Dataproc_StageShuffleWriteMetrics');
