<?php


namespace Google\Service\Texttospeech;

class GenerateVoiceCloningKeyRequest extends \Google\Model
{
  
  public $consentScript;
  
  public $languageCode;
  protected $referenceAudioType = InputAudio::class;
  protected $referenceAudioDataType = '';
  protected $voiceTalentConsentType = InputAudio::class;
  protected $voiceTalentConsentDataType = '';

  
  public function setConsentScript($consentScript)
  {
    $this->consentScript = $consentScript;
  }
  
  public function getConsentScript()
  {
    return $this->consentScript;
  }
  
  public function setLanguageCode($languageCode)
  {
    $this->languageCode = $languageCode;
  }
  
  public function getLanguageCode()
  {
    return $this->languageCode;
  }
  
  public function setReferenceAudio(InputAudio $referenceAudio)
  {
    $this->referenceAudio = $referenceAudio;
  }
  
  public function getReferenceAudio()
  {
    return $this->referenceAudio;
  }
  
  public function setVoiceTalentConsent(InputAudio $voiceTalentConsent)
  {
    $this->voiceTalentConsent = $voiceTalentConsent;
  }
  
  public function getVoiceTalentConsent()
  {
    return $this->voiceTalentConsent;
  }
}


class_alias(GenerateVoiceCloningKeyRequest::class, 'Google_Service_Texttospeech_GenerateVoiceCloningKeyRequest');
