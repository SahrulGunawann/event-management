<?php


namespace Google\Service\Dataproc;

class ShuffleWriteQuantileMetrics extends \Google\Model
{
  protected $writeBytesType = Quantiles::class;
  protected $writeBytesDataType = '';
  protected $writeRecordsType = Quantiles::class;
  protected $writeRecordsDataType = '';
  protected $writeTimeNanosType = Quantiles::class;
  protected $writeTimeNanosDataType = '';

  
  public function setWriteBytes(Quantiles $writeBytes)
  {
    $this->writeBytes = $writeBytes;
  }
  
  public function getWriteBytes()
  {
    return $this->writeBytes;
  }
  
  public function setWriteRecords(Quantiles $writeRecords)
  {
    $this->writeRecords = $writeRecords;
  }
  
  public function getWriteRecords()
  {
    return $this->writeRecords;
  }
  
  public function setWriteTimeNanos(Quantiles $writeTimeNanos)
  {
    $this->writeTimeNanos = $writeTimeNanos;
  }
  
  public function getWriteTimeNanos()
  {
    return $this->writeTimeNanos;
  }
}


class_alias(ShuffleWriteQuantileMetrics::class, 'Google_Service_Dataproc_ShuffleWriteQuantileMetrics');
