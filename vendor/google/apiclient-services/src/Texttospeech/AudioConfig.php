<?php


namespace Google\Service\Texttospeech;

class AudioConfig extends \Google\Collection
{
  
  public const AUDIO_ENCODING_AUDIO_ENCODING_UNSPECIFIED = 'AUDIO_ENCODING_UNSPECIFIED';
  
  public const AUDIO_ENCODING_LINEAR16 = 'LINEAR16';
  
  public const AUDIO_ENCODING_MP3 = 'MP3';
  
  public const AUDIO_ENCODING_OGG_OPUS = 'OGG_OPUS';
  
  public const AUDIO_ENCODING_MULAW = 'MULAW';
  
  public const AUDIO_ENCODING_ALAW = 'ALAW';
  
  public const AUDIO_ENCODING_PCM = 'PCM';
  
  public const AUDIO_ENCODING_M4A = 'M4A';
  protected $collection_key = 'effectsProfileId';
  
  public $audioEncoding;
  
  public $effectsProfileId;
  
  public $pitch;
  
  public $sampleRateHertz;
  
  public $speakingRate;
  
  public $volumeGainDb;

  
  public function setAudioEncoding($audioEncoding)
  {
    $this->audioEncoding = $audioEncoding;
  }
  
  public function getAudioEncoding()
  {
    return $this->audioEncoding;
  }
  
  public function setEffectsProfileId($effectsProfileId)
  {
    $this->effectsProfileId = $effectsProfileId;
  }
  
  public function getEffectsProfileId()
  {
    return $this->effectsProfileId;
  }
  public function setPitch($pitch)
  {
    $this->pitch = $pitch;
  }
  public function getPitch()
  {
    return $this->pitch;
  }
  
  public function setSampleRateHertz($sampleRateHertz)
  {
    $this->sampleRateHertz = $sampleRateHertz;
  }
  
  public function getSampleRateHertz()
  {
    return $this->sampleRateHertz;
  }
  public function setSpeakingRate($speakingRate)
  {
    $this->speakingRate = $speakingRate;
  }
  public function getSpeakingRate()
  {
    return $this->speakingRate;
  }
  public function setVolumeGainDb($volumeGainDb)
  {
    $this->volumeGainDb = $volumeGainDb;
  }
  public function getVolumeGainDb()
  {
    return $this->volumeGainDb;
  }
}


class_alias(AudioConfig::class, 'Google_Service_Texttospeech_AudioConfig');
