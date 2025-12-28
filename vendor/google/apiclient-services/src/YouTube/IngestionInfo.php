<?php


namespace Google\Service\YouTube;

class IngestionInfo extends \Google\Model
{
  
  public $backupIngestionAddress;
  
  public $ingestionAddress;
  
  public $rtmpsBackupIngestionAddress;
  
  public $rtmpsIngestionAddress;
  
  public $streamName;

  
  public function setBackupIngestionAddress($backupIngestionAddress)
  {
    $this->backupIngestionAddress = $backupIngestionAddress;
  }
  
  public function getBackupIngestionAddress()
  {
    return $this->backupIngestionAddress;
  }
  
  public function setIngestionAddress($ingestionAddress)
  {
    $this->ingestionAddress = $ingestionAddress;
  }
  
  public function getIngestionAddress()
  {
    return $this->ingestionAddress;
  }
  
  public function setRtmpsBackupIngestionAddress($rtmpsBackupIngestionAddress)
  {
    $this->rtmpsBackupIngestionAddress = $rtmpsBackupIngestionAddress;
  }
  
  public function getRtmpsBackupIngestionAddress()
  {
    return $this->rtmpsBackupIngestionAddress;
  }
  
  public function setRtmpsIngestionAddress($rtmpsIngestionAddress)
  {
    $this->rtmpsIngestionAddress = $rtmpsIngestionAddress;
  }
  
  public function getRtmpsIngestionAddress()
  {
    return $this->rtmpsIngestionAddress;
  }
  
  public function setStreamName($streamName)
  {
    $this->streamName = $streamName;
  }
  
  public function getStreamName()
  {
    return $this->streamName;
  }
}


class_alias(IngestionInfo::class, 'Google_Service_YouTube_IngestionInfo');
