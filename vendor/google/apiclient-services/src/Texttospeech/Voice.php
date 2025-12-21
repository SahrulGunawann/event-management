<?php


namespace Google\Service\Texttospeech;

class Voice extends \Google\Collection
{
  
  public const SSML_GENDER_SSML_VOICE_GENDER_UNSPECIFIED = 'SSML_VOICE_GENDER_UNSPECIFIED';
  
  public const SSML_GENDER_MALE = 'MALE';
  
  public const SSML_GENDER_FEMALE = 'FEMALE';
  
  public const SSML_GENDER_NEUTRAL = 'NEUTRAL';
  protected $collection_key = 'languageCodes';
  
  public $languageCodes;
  
  public $name;
  
  public $naturalSampleRateHertz;
  
  public $ssmlGender;

  
  public function setLanguageCodes($languageCodes)
  {
    $this->languageCodes = $languageCodes;
  }
  
  public function getLanguageCodes()
  {
    return $this->languageCodes;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setNaturalSampleRateHertz($naturalSampleRateHertz)
  {
    $this->naturalSampleRateHertz = $naturalSampleRateHertz;
  }
  
  public function getNaturalSampleRateHertz()
  {
    return $this->naturalSampleRateHertz;
  }
  
  public function setSsmlGender($ssmlGender)
  {
    $this->ssmlGender = $ssmlGender;
  }
  
  public function getSsmlGender()
  {
    return $this->ssmlGender;
  }
}


class_alias(Voice::class, 'Google_Service_Texttospeech_Voice');
