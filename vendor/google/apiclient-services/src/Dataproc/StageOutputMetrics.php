<?php


namespace Google\Service\Dataproc;

class StageOutputMetrics extends \Google\Model
{
  
  public $bytesWritten;
  
  public $recordsWritten;

  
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
}


class_alias(StageOutputMetrics::class, 'Google_Service_Dataproc_StageOutputMetrics');
