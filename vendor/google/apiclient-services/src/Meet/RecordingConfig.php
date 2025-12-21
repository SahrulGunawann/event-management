<?php


namespace Google\Service\Meet;

class RecordingConfig extends \Google\Model
{
  
  public const AUTO_RECORDING_GENERATION_AUTO_GENERATION_TYPE_UNSPECIFIED = 'AUTO_GENERATION_TYPE_UNSPECIFIED';
  
  public const AUTO_RECORDING_GENERATION_ON = 'ON';
  
  public const AUTO_RECORDING_GENERATION_OFF = 'OFF';
  
  public $autoRecordingGeneration;

  
  public function setAutoRecordingGeneration($autoRecordingGeneration)
  {
    $this->autoRecordingGeneration = $autoRecordingGeneration;
  }
  
  public function getAutoRecordingGeneration()
  {
    return $this->autoRecordingGeneration;
  }
}


class_alias(RecordingConfig::class, 'Google_Service_Meet_RecordingConfig');
