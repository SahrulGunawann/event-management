<?php


namespace Google\Service\Texttospeech;

class CustomPronunciationParams extends \Google\Model
{
  
  public const PHONETIC_ENCODING_PHONETIC_ENCODING_UNSPECIFIED = 'PHONETIC_ENCODING_UNSPECIFIED';
  
  public const PHONETIC_ENCODING_PHONETIC_ENCODING_IPA = 'PHONETIC_ENCODING_IPA';
  
  public const PHONETIC_ENCODING_PHONETIC_ENCODING_X_SAMPA = 'PHONETIC_ENCODING_X_SAMPA';
  
  public const PHONETIC_ENCODING_PHONETIC_ENCODING_JAPANESE_YOMIGANA = 'PHONETIC_ENCODING_JAPANESE_YOMIGANA';
  
  public const PHONETIC_ENCODING_PHONETIC_ENCODING_PINYIN = 'PHONETIC_ENCODING_PINYIN';
  
  public $phoneticEncoding;
  
  public $phrase;
  
  public $pronunciation;

  
  public function setPhoneticEncoding($phoneticEncoding)
  {
    $this->phoneticEncoding = $phoneticEncoding;
  }
  
  public function getPhoneticEncoding()
  {
    return $this->phoneticEncoding;
  }
  
  public function setPhrase($phrase)
  {
    $this->phrase = $phrase;
  }
  
  public function getPhrase()
  {
    return $this->phrase;
  }
  
  public function setPronunciation($pronunciation)
  {
    $this->pronunciation = $pronunciation;
  }
  
  public function getPronunciation()
  {
    return $this->pronunciation;
  }
}


class_alias(CustomPronunciationParams::class, 'Google_Service_Texttospeech_CustomPronunciationParams');
