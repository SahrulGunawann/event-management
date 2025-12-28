<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowCxV3OutputAudioConfig extends \Google\Model
{
  
  public const AUDIO_ENCODING_OUTPUT_AUDIO_ENCODING_UNSPECIFIED = 'OUTPUT_AUDIO_ENCODING_UNSPECIFIED';
  
  public const AUDIO_ENCODING_OUTPUT_AUDIO_ENCODING_LINEAR_16 = 'OUTPUT_AUDIO_ENCODING_LINEAR_16';
  
  public const AUDIO_ENCODING_OUTPUT_AUDIO_ENCODING_MP3 = 'OUTPUT_AUDIO_ENCODING_MP3';
  
  public const AUDIO_ENCODING_OUTPUT_AUDIO_ENCODING_MP3_64_KBPS = 'OUTPUT_AUDIO_ENCODING_MP3_64_KBPS';
  
  public const AUDIO_ENCODING_OUTPUT_AUDIO_ENCODING_OGG_OPUS = 'OUTPUT_AUDIO_ENCODING_OGG_OPUS';
  
  public const AUDIO_ENCODING_OUTPUT_AUDIO_ENCODING_MULAW = 'OUTPUT_AUDIO_ENCODING_MULAW';
  
  public const AUDIO_ENCODING_OUTPUT_AUDIO_ENCODING_ALAW = 'OUTPUT_AUDIO_ENCODING_ALAW';
  
  public $audioEncoding;
  
  public $sampleRateHertz;
  protected $synthesizeSpeechConfigType = GoogleCloudDialogflowCxV3SynthesizeSpeechConfig::class;
  protected $synthesizeSpeechConfigDataType = '';

  
  public function setAudioEncoding($audioEncoding)
  {
    $this->audioEncoding = $audioEncoding;
  }
  
  public function getAudioEncoding()
  {
    return $this->audioEncoding;
  }
  
  public function setSampleRateHertz($sampleRateHertz)
  {
    $this->sampleRateHertz = $sampleRateHertz;
  }
  
  public function getSampleRateHertz()
  {
    return $this->sampleRateHertz;
  }
  
  public function setSynthesizeSpeechConfig(GoogleCloudDialogflowCxV3SynthesizeSpeechConfig $synthesizeSpeechConfig)
  {
    $this->synthesizeSpeechConfig = $synthesizeSpeechConfig;
  }
  
  public function getSynthesizeSpeechConfig()
  {
    return $this->synthesizeSpeechConfig;
  }
}


class_alias(GoogleCloudDialogflowCxV3OutputAudioConfig::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowCxV3OutputAudioConfig');
