<?php


namespace Google\Service\Meet;

class ArtifactConfig extends \Google\Model
{
  protected $recordingConfigType = RecordingConfig::class;
  protected $recordingConfigDataType = '';
  protected $smartNotesConfigType = SmartNotesConfig::class;
  protected $smartNotesConfigDataType = '';
  protected $transcriptionConfigType = TranscriptionConfig::class;
  protected $transcriptionConfigDataType = '';

  
  public function setRecordingConfig(RecordingConfig $recordingConfig)
  {
    $this->recordingConfig = $recordingConfig;
  }
  
  public function getRecordingConfig()
  {
    return $this->recordingConfig;
  }
  
  public function setSmartNotesConfig(SmartNotesConfig $smartNotesConfig)
  {
    $this->smartNotesConfig = $smartNotesConfig;
  }
  
  public function getSmartNotesConfig()
  {
    return $this->smartNotesConfig;
  }
  
  public function setTranscriptionConfig(TranscriptionConfig $transcriptionConfig)
  {
    $this->transcriptionConfig = $transcriptionConfig;
  }
  
  public function getTranscriptionConfig()
  {
    return $this->transcriptionConfig;
  }
}


class_alias(ArtifactConfig::class, 'Google_Service_Meet_ArtifactConfig');
