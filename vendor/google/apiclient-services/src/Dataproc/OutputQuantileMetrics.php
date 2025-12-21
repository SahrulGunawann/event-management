<?php


namespace Google\Service\Dataproc;

class OutputQuantileMetrics extends \Google\Model
{
  protected $bytesWrittenType = Quantiles::class;
  protected $bytesWrittenDataType = '';
  protected $recordsWrittenType = Quantiles::class;
  protected $recordsWrittenDataType = '';

  
  public function setBytesWritten(Quantiles $bytesWritten)
  {
    $this->bytesWritten = $bytesWritten;
  }
  
  public function getBytesWritten()
  {
    return $this->bytesWritten;
  }
  
  public function setRecordsWritten(Quantiles $recordsWritten)
  {
    $this->recordsWritten = $recordsWritten;
  }
  
  public function getRecordsWritten()
  {
    return $this->recordsWritten;
  }
}


class_alias(OutputQuantileMetrics::class, 'Google_Service_Dataproc_OutputQuantileMetrics');
