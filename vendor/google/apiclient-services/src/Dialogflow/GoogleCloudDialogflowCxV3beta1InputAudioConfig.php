<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowCxV3beta1InputAudioConfig extends \Google\Collection
{
  
  public const AUDIO_ENCODING_AUDIO_ENCODING_UNSPECIFIED = 'AUDIO_ENCODING_UNSPECIFIED';
  
  public const AUDIO_ENCODING_AUDIO_ENCODING_LINEAR_16 = 'AUDIO_ENCODING_LINEAR_16';
  
  public const AUDIO_ENCODING_AUDIO_ENCODING_FLAC = 'AUDIO_ENCODING_FLAC';
  
  public const AUDIO_ENCODING_AUDIO_ENCODING_MULAW = 'AUDIO_ENCODING_MULAW';
  
  public const AUDIO_ENCODING_AUDIO_ENCODING_AMR = 'AUDIO_ENCODING_AMR';
  
  public const AUDIO_ENCODING_AUDIO_ENCODING_AMR_WB = 'AUDIO_ENCODING_AMR_WB';
  
  public const AUDIO_ENCODING_AUDIO_ENCODING_OGG_OPUS = 'AUDIO_ENCODING_OGG_OPUS';
  
  public const AUDIO_ENCODING_AUDIO_ENCODING_SPEEX_WITH_HEADER_BYTE = 'AUDIO_ENCODING_SPEEX_WITH_HEADER_BYTE';
  
  public const AUDIO_ENCODING_AUDIO_ENCODING_ALAW = 'AUDIO_ENCODING_ALAW';
  
  public const MODEL_VARIANT_SPEECH_MODEL_VARIANT_UNSPECIFIED = 'SPEECH_MODEL_VARIANT_UNSPECIFIED';
  
  public const MODEL_VARIANT_USE_BEST_AVAILABLE = 'USE_BEST_AVAILABLE';
  
  public const MODEL_VARIANT_USE_STANDARD = 'USE_STANDARD';
  
  public const MODEL_VARIANT_USE_ENHANCED = 'USE_ENHANCED';
  protected $collection_key = 'phraseHints';
  
  public $audioEncoding;
  protected $bargeInConfigType = GoogleCloudDialogflowCxV3beta1BargeInConfig::class;
  protected $bargeInConfigDataType = '';
  
  public $enableWordInfo;
  
  public $model;
  
  public $modelVariant;
  
  public $optOutConformerModelMigration;
  
  public $phraseHints;
  
  public $sampleRateHertz;
  
  public $singleUtterance;

  
  public function setAudioEncoding($audioEncoding)
  {
    $this->audioEncoding = $audioEncoding;
  }
  
  public function getAudioEncoding()
  {
    return $this->audioEncoding;
  }
  
  public function setBargeInConfig(GoogleCloudDialogflowCxV3beta1BargeInConfig $bargeInConfig)
  {
    $this->bargeInConfig = $bargeInConfig;
  }
  
  public function getBargeInConfig()
  {
    return $this->bargeInConfig;
  }
  
  public function setEnableWordInfo($enableWordInfo)
  {
    $this->enableWordInfo = $enableWordInfo;
  }
  
  public function getEnableWordInfo()
  {
    return $this->enableWordInfo;
  }
  
  public function setModel($model)
  {
    $this->model = $model;
  }
  
  public function getModel()
  {
    return $this->model;
  }
  
  public function setModelVariant($modelVariant)
  {
    $this->modelVariant = $modelVariant;
  }
  
  public function getModelVariant()
  {
    return $this->modelVariant;
  }
  
  public function setOptOutConformerModelMigration($optOutConformerModelMigration)
  {
    $this->optOutConformerModelMigration = $optOutConformerModelMigration;
  }
  
  public function getOptOutConformerModelMigration()
  {
    return $this->optOutConformerModelMigration;
  }
  
  public function setPhraseHints($phraseHints)
  {
    $this->phraseHints = $phraseHints;
  }
  
  public function getPhraseHints()
  {
    return $this->phraseHints;
  }
  
  public function setSampleRateHertz($sampleRateHertz)
  {
    $this->sampleRateHertz = $sampleRateHertz;
  }
  
  public function getSampleRateHertz()
  {
    return $this->sampleRateHertz;
  }
  
  public function setSingleUtterance($singleUtterance)
  {
    $this->singleUtterance = $singleUtterance;
  }
  
  public function getSingleUtterance()
  {
    return $this->singleUtterance;
  }
}


class_alias(GoogleCloudDialogflowCxV3beta1InputAudioConfig::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowCxV3beta1InputAudioConfig');
