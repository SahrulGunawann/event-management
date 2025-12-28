<?php


namespace Google\Service\Meet;

class TranscriptionConfig extends \Google\Model
{
  
  public const AUTO_TRANSCRIPTION_GENERATION_AUTO_GENERATION_TYPE_UNSPECIFIED = 'AUTO_GENERATION_TYPE_UNSPECIFIED';
  
  public const AUTO_TRANSCRIPTION_GENERATION_ON = 'ON';
  
  public const AUTO_TRANSCRIPTION_GENERATION_OFF = 'OFF';
  
  public $autoTranscriptionGeneration;

  
  public function setAutoTranscriptionGeneration($autoTranscriptionGeneration)
  {
    $this->autoTranscriptionGeneration = $autoTranscriptionGeneration;
  }
  
  public function getAutoTranscriptionGeneration()
  {
    return $this->autoTranscriptionGeneration;
  }
}


class_alias(TranscriptionConfig::class, 'Google_Service_Meet_TranscriptionConfig');
