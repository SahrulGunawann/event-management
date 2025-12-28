<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowV2beta1StreamingRecognitionResult extends \Google\Collection
{
  
  public const MESSAGE_TYPE_MESSAGE_TYPE_UNSPECIFIED = 'MESSAGE_TYPE_UNSPECIFIED';
  
  public const MESSAGE_TYPE_TRANSCRIPT = 'TRANSCRIPT';
  
  public const MESSAGE_TYPE_END_OF_SINGLE_UTTERANCE = 'END_OF_SINGLE_UTTERANCE';
  
  public const MESSAGE_TYPE_DTMF_DIGITS = 'DTMF_DIGITS';
  
  public const MESSAGE_TYPE_PARTIAL_DTMF_DIGITS = 'PARTIAL_DTMF_DIGITS';
  protected $collection_key = 'speechWordInfo';
  
  public $confidence;
  protected $dtmfDigitsType = GoogleCloudDialogflowV2beta1TelephonyDtmfEvents::class;
  protected $dtmfDigitsDataType = '';
  
  public $isFinal;
  
  public $languageCode;
  
  public $messageType;
  
  public $speechEndOffset;
  protected $speechWordInfoType = GoogleCloudDialogflowV2beta1SpeechWordInfo::class;
  protected $speechWordInfoDataType = 'array';
  
  public $stability;
  
  public $transcript;

  
  public function setConfidence($confidence)
  {
    $this->confidence = $confidence;
  }
  
  public function getConfidence()
  {
    return $this->confidence;
  }
  
  public function setDtmfDigits(GoogleCloudDialogflowV2beta1TelephonyDtmfEvents $dtmfDigits)
  {
    $this->dtmfDigits = $dtmfDigits;
  }
  
  public function getDtmfDigits()
  {
    return $this->dtmfDigits;
  }
  
  public function setIsFinal($isFinal)
  {
    $this->isFinal = $isFinal;
  }
  
  public function getIsFinal()
  {
    return $this->isFinal;
  }
  
  public function setLanguageCode($languageCode)
  {
    $this->languageCode = $languageCode;
  }
  
  public function getLanguageCode()
  {
    return $this->languageCode;
  }
  
  public function setMessageType($messageType)
  {
    $this->messageType = $messageType;
  }
  
  public function getMessageType()
  {
    return $this->messageType;
  }
  
  public function setSpeechEndOffset($speechEndOffset)
  {
    $this->speechEndOffset = $speechEndOffset;
  }
  
  public function getSpeechEndOffset()
  {
    return $this->speechEndOffset;
  }
  
  public function setSpeechWordInfo($speechWordInfo)
  {
    $this->speechWordInfo = $speechWordInfo;
  }
  
  public function getSpeechWordInfo()
  {
    return $this->speechWordInfo;
  }
  
  public function setStability($stability)
  {
    $this->stability = $stability;
  }
  
  public function getStability()
  {
    return $this->stability;
  }
  
  public function setTranscript($transcript)
  {
    $this->transcript = $transcript;
  }
  
  public function getTranscript()
  {
    return $this->transcript;
  }
}


class_alias(GoogleCloudDialogflowV2beta1StreamingRecognitionResult::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowV2beta1StreamingRecognitionResult');
