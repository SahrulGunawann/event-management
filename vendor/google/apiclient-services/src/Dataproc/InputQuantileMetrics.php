<?php


namespace Google\Service\Dataproc;

class InputQuantileMetrics extends \Google\Model
{
  protected $bytesReadType = Quantiles::class;
  protected $bytesReadDataType = '';
  protected $recordsReadType = Quantiles::class;
  protected $recordsReadDataType = '';

  
  public function setBytesRead(Quantiles $bytesRead)
  {
    $this->bytesRead = $bytesRead;
  }
  
  public function getBytesRead()
  {
    return $this->bytesRead;
  }
  
  public function setRecordsRead(Quantiles $recordsRead)
  {
    $this->recordsRead = $recordsRead;
  }
  
  public function getRecordsRead()
  {
    return $this->recordsRead;
  }
}


class_alias(InputQuantileMetrics::class, 'Google_Service_Dataproc_InputQuantileMetrics');
