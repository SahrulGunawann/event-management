<?php


namespace Google\Service\CloudSearch;

class VoicePhoneNumber extends \Google\Model
{
  
  public $e164;
  protected $i18nDataType = VoicePhoneNumberI18nData::class;
  protected $i18nDataDataType = '';

  
  public function setE164($e164)
  {
    $this->e164 = $e164;
  }
  
  public function getE164()
  {
    return $this->e164;
  }
  
  public function setI18nData(VoicePhoneNumberI18nData $i18nData)
  {
    $this->i18nData = $i18nData;
  }
  
  public function getI18nData()
  {
    return $this->i18nData;
  }
}


class_alias(VoicePhoneNumber::class, 'Google_Service_CloudSearch_VoicePhoneNumber');
