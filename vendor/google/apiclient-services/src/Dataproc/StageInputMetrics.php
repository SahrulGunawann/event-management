<?php


namespace Google\Service\Dataproc;

class StageInputMetrics extends \Google\Model
{
  
  public $bytesRead;
  
  public $recordsRead;

  
  public function setBytesRead($bytesRead)
  {
    $this->bytesRead = $bytesRead;
  }
  
  public function getBytesRead()
  {
    return $this->bytesRead;
  }
  
  public function setRecordsRead($recordsRead)
  {
    $this->recordsRead = $recordsRead;
  }
  
  public function getRecordsRead()
  {
    return $this->recordsRead;
  }
}


class_alias(StageInputMetrics::class, 'Google_Service_Dataproc_StageInputMetrics');
