<?php


namespace Google\Service\Speech;

class RecognitionConfig extends \Google\Collection
{
  
  public const ENCODING_ENCODING_UNSPECIFIED = 'ENCODING_UNSPECIFIED';
  
  public const ENCODING_LINEAR16 = 'LINEAR16';
  
  public const ENCODING_FLAC = 'FLAC';
  
  public const ENCODING_MULAW = 'MULAW';
  
  public const ENCODING_AMR = 'AMR';
  
  public const ENCODING_AMR_WB = 'AMR_WB';
  
  public const ENCODING_OGG_OPUS = 'OGG_OPUS';
  
  public const ENCODING_SPEEX_WITH_HEADER_BYTE = 'SPEEX_WITH_HEADER_BYTE';
  
  public const ENCODING_MP3 = 'MP3';
  
  public const ENCODING_WEBM_OPUS = 'WEBM_OPUS';
  
  public const ENCODING_ALAW = 'ALAW';
  protected $collection_key = 'speechContexts';
  protected $adaptationType = SpeechAdaptation::class;
  protected $adaptationDataType = '';
  
  public $alternativeLanguageCodes;
  
  public $audioChannelCount;
  protected $diarizationConfigType = SpeakerDiarizationConfig::class;
  protected $diarizationConfigDataType = '';
  
  public $enableAutomaticPunctuation;
  
  public $enableSeparateRecognitionPerChannel;
  
  public $enableSpokenEmojis;
  
  public $enableSpokenPunctuation;
  
  public $enableWordConfidence;
  
  public $enableWordTimeOffsets;
  
  public $encoding;
  
  public $languageCode;
  
  public $maxAlternatives;
  protected $metadataType = RecognitionMetadata::class;
  protected $metadataDataType = '';
  
  public $model;
  
  public $profanityFilter;
  
  public $sampleRateHertz;
  protected $speechContextsType = SpeechContext::class;
  protected $speechContextsDataType = 'array';
  protected $transcriptNormalizationType = TranscriptNormalization::class;
  protected $transcriptNormalizationDataType = '';
  
  public $useEnhanced;

  
  public function setAdaptation(SpeechAdaptation $adaptation)
  {
    $this->adaptation = $adaptation;
  }
  
  public function getAdaptation()
  {
    return $this->adaptation;
  }
  
  public function setAlternativeLanguageCodes($alternativeLanguageCodes)
  {
    $this->alternativeLanguageCodes = $alternativeLanguageCodes;
  }
  
  public function getAlternativeLanguageCodes()
  {
    return $this->alternativeLanguageCodes;
  }
  
  public function setAudioChannelCount($audioChannelCount)
  {
    $this->audioChannelCount = $audioChannelCount;
  }
  
  public function getAudioChannelCount()
  {
    return $this->audioChannelCount;
  }
  
  public function setDiarizationConfig(SpeakerDiarizationConfig $diarizationConfig)
  {
    $this->diarizationConfig = $diarizationConfig;
  }
  
  public function getDiarizationConfig()
  {
    return $this->diarizationConfig;
  }
  
  public function setEnableAutomaticPunctuation($enableAutomaticPunctuation)
  {
    $this->enableAutomaticPunctuation = $enableAutomaticPunctuation;
  }
  
  public function getEnableAutomaticPunctuation()
  {
    return $this->enableAutomaticPunctuation;
  }
  
  public function setEnableSeparateRecognitionPerChannel($enableSeparateRecognitionPerChannel)
  {
    $this->enableSeparateRecognitionPerChannel = $enableSeparateRecognitionPerChannel;
  }
  
  public function getEnableSeparateRecognitionPerChannel()
  {
    return $this->enableSeparateRecognitionPerChannel;
  }
  
  public function setEnableSpokenEmojis($enableSpokenEmojis)
  {
    $this->enableSpokenEmojis = $enableSpokenEmojis;
  }
  
  public function getEnableSpokenEmojis()
  {
    return $this->enableSpokenEmojis;
  }
  
  public function setEnableSpokenPunctuation($enableSpokenPunctuation)
  {
    $this->enableSpokenPunctuation = $enableSpokenPunctuation;
  }
  
  public function getEnableSpokenPunctuation()
  {
    return $this->enableSpokenPunctuation;
  }
  
  public function setEnableWordConfidence($enableWordConfidence)
  {
    $this->enableWordConfidence = $enableWordConfidence;
  }
  
  public function getEnableWordConfidence()
  {
    return $this->enableWordConfidence;
  }
  
  public function setEnableWordTimeOffsets($enableWordTimeOffsets)
  {
    $this->enableWordTimeOffsets = $enableWordTimeOffsets;
  }
  
  public function getEnableWordTimeOffsets()
  {
    return $this->enableWordTimeOffsets;
  }
  
  public function setEncoding($encoding)
  {
    $this->encoding = $encoding;
  }
  
  public function getEncoding()
  {
    return $this->encoding;
  }
  
  public function setLanguageCode($languageCode)
  {
    $this->languageCode = $languageCode;
  }
  
  public function getLanguageCode()
  {
    return $this->languageCode;
  }
  
  public function setMaxAlternatives($maxAlternatives)
  {
    $this->maxAlternatives = $maxAlternatives;
  }
  
  public function getMaxAlternatives()
  {
    return $this->maxAlternatives;
  }
  
  public function setMetadata(RecognitionMetadata $metadata)
  {
    $this->metadata = $metadata;
  }
  
  public function getMetadata()
  {
    return $this->metadata;
  }
  
  public function setModel($model)
  {
    $this->model = $model;
  }
  
  public function getModel()
  {
    return $this->model;
  }
  
  public function setProfanityFilter($profanityFilter)
  {
    $this->profanityFilter = $profanityFilter;
  }
  
  public function getProfanityFilter()
  {
    return $this->profanityFilter;
  }
  
  public function setSampleRateHertz($sampleRateHertz)
  {
    $this->sampleRateHertz = $sampleRateHertz;
  }
  
  public function getSampleRateHertz()
  {
    return $this->sampleRateHertz;
  }
  
  public function setSpeechContexts($speechContexts)
  {
    $this->speechContexts = $speechContexts;
  }
  
  public function getSpeechContexts()
  {
    return $this->speechContexts;
  }
  
  public function setTranscriptNormalization(TranscriptNormalization $transcriptNormalization)
  {
    $this->transcriptNormalization = $transcriptNormalization;
  }
  
  public function getTranscriptNormalization()
  {
    return $this->transcriptNormalization;
  }
  
  public function setUseEnhanced($useEnhanced)
  {
    $this->useEnhanced = $useEnhanced;
  }
  
  public function getUseEnhanced()
  {
    return $this->useEnhanced;
  }
}


class_alias(RecognitionConfig::class, 'Google_Service_Speech_RecognitionConfig');
