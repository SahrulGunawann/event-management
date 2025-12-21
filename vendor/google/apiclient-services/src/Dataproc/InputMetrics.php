<?php


namespace Google\Service\Dataproc;

class InputMetrics extends \Google\Model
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


class_alias(InputMetrics::class, 'Google_Service_Dataproc_InputMetrics');
