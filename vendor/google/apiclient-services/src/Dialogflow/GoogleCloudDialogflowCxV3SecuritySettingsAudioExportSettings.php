<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowCxV3SecuritySettingsAudioExportSettings extends \Google\Model
{
  
  public const AUDIO_FORMAT_AUDIO_FORMAT_UNSPECIFIED = 'AUDIO_FORMAT_UNSPECIFIED';
  
  public const AUDIO_FORMAT_MULAW = 'MULAW';
  
  public const AUDIO_FORMAT_MP3 = 'MP3';
  
  public const AUDIO_FORMAT_OGG = 'OGG';
  
  public $audioExportPattern;
  
  public $audioFormat;
  
  public $enableAudioRedaction;
  
  public $gcsBucket;
  
  public $storeTtsAudio;

  
  public function setAudioExportPattern($audioExportPattern)
  {
    $this->audioExportPattern = $audioExportPattern;
  }
  
  public function getAudioExportPattern()
  {
    return $this->audioExportPattern;
  }
  
  public function setAudioFormat($audioFormat)
  {
    $this->audioFormat = $audioFormat;
  }
  
  public function getAudioFormat()
  {
    return $this->audioFormat;
  }
  
  public function setEnableAudioRedaction($enableAudioRedaction)
  {
    $this->enableAudioRedaction = $enableAudioRedaction;
  }
  
  public function getEnableAudioRedaction()
  {
    return $this->enableAudioRedaction;
  }
  
  public function setGcsBucket($gcsBucket)
  {
    $this->gcsBucket = $gcsBucket;
  }
  
  public function getGcsBucket()
  {
    return $this->gcsBucket;
  }
  
  public function setStoreTtsAudio($storeTtsAudio)
  {
    $this->storeTtsAudio = $storeTtsAudio;
  }
  
  public function getStoreTtsAudio()
  {
    return $this->storeTtsAudio;
  }
}


class_alias(GoogleCloudDialogflowCxV3SecuritySettingsAudioExportSettings::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowCxV3SecuritySettingsAudioExportSettings');
