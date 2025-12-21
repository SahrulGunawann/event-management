<?php


namespace Google\Service\DLP;

class GooglePrivacyDlpV2CharacterMaskConfig extends \Google\Collection
{
  protected $collection_key = 'charactersToIgnore';
  protected $charactersToIgnoreType = GooglePrivacyDlpV2CharsToIgnore::class;
  protected $charactersToIgnoreDataType = 'array';
  
  public $maskingCharacter;
  
  public $numberToMask;
  
  public $reverseOrder;

  
  public function setCharactersToIgnore($charactersToIgnore)
  {
    $this->charactersToIgnore = $charactersToIgnore;
  }
  
  public function getCharactersToIgnore()
  {
    return $this->charactersToIgnore;
  }
  
  public function setMaskingCharacter($maskingCharacter)
  {
    $this->maskingCharacter = $maskingCharacter;
  }
  
  public function getMaskingCharacter()
  {
    return $this->maskingCharacter;
  }
  
  public function setNumberToMask($numberToMask)
  {
    $this->numberToMask = $numberToMask;
  }
  
  public function getNumberToMask()
  {
    return $this->numberToMask;
  }
  
  public function setReverseOrder($reverseOrder)
  {
    $this->reverseOrder = $reverseOrder;
  }
  
  public function getReverseOrder()
  {
    return $this->reverseOrder;
  }
}


class_alias(GooglePrivacyDlpV2CharacterMaskConfig::class, 'Google_Service_DLP_GooglePrivacyDlpV2CharacterMaskConfig');
