<?php


namespace Google\Service\Texttospeech;

class MultiSpeakerVoiceConfig extends \Google\Collection
{
  protected $collection_key = 'speakerVoiceConfigs';
  protected $speakerVoiceConfigsType = MultispeakerPrebuiltVoice::class;
  protected $speakerVoiceConfigsDataType = 'array';

  
  public function setSpeakerVoiceConfigs($speakerVoiceConfigs)
  {
    $this->speakerVoiceConfigs = $speakerVoiceConfigs;
  }
  
  public function getSpeakerVoiceConfigs()
  {
    return $this->speakerVoiceConfigs;
  }
}


class_alias(MultiSpeakerVoiceConfig::class, 'Google_Service_Texttospeech_MultiSpeakerVoiceConfig');
