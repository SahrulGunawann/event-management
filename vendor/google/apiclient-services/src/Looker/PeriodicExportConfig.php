<?php


namespace Google\Service\Looker;

class PeriodicExportConfig extends \Google\Model
{
  
  public $gcsUri;
  
  public $kmsKey;
  protected $startTimeType = TimeOfDay::class;
  protected $startTimeDataType = '';

  
  public function setGcsUri($gcsUri)
  {
    $this->gcsUri = $gcsUri;
  }
  
  public function getGcsUri()
  {
    return $this->gcsUri;
  }
  
  public function setKmsKey($kmsKey)
  {
    $this->kmsKey = $kmsKey;
  }
  
  public function getKmsKey()
  {
    return $this->kmsKey;
  }
  
  public function setStartTime(TimeOfDay $startTime)
  {
    $this->startTime = $startTime;
  }
  
  public function getStartTime()
  {
    return $this->startTime;
  }
}


class_alias(PeriodicExportConfig::class, 'Google_Service_Looker_PeriodicExportConfig');
