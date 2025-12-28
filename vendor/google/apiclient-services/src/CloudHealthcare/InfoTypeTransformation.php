<?php


namespace Google\Service\CloudHealthcare;

class InfoTypeTransformation extends \Google\Collection
{
  protected $collection_key = 'infoTypes';
  protected $characterMaskConfigType = CharacterMaskConfig::class;
  protected $characterMaskConfigDataType = '';
  protected $cryptoHashConfigType = CryptoHashConfig::class;
  protected $cryptoHashConfigDataType = '';
  protected $dateShiftConfigType = DateShiftConfig::class;
  protected $dateShiftConfigDataType = '';
  
  public $infoTypes;
  protected $redactConfigType = RedactConfig::class;
  protected $redactConfigDataType = '';
  protected $replaceWithInfoTypeConfigType = ReplaceWithInfoTypeConfig::class;
  protected $replaceWithInfoTypeConfigDataType = '';

  
  public function setCharacterMaskConfig(CharacterMaskConfig $characterMaskConfig)
  {
    $this->characterMaskConfig = $characterMaskConfig;
  }
  
  public function getCharacterMaskConfig()
  {
    return $this->characterMaskConfig;
  }
  
  public function setCryptoHashConfig(CryptoHashConfig $cryptoHashConfig)
  {
    $this->cryptoHashConfig = $cryptoHashConfig;
  }
  
  public function getCryptoHashConfig()
  {
    return $this->cryptoHashConfig;
  }
  
  public function setDateShiftConfig(DateShiftConfig $dateShiftConfig)
  {
    $this->dateShiftConfig = $dateShiftConfig;
  }
  
  public function getDateShiftConfig()
  {
    return $this->dateShiftConfig;
  }
  
  public function setInfoTypes($infoTypes)
  {
    $this->infoTypes = $infoTypes;
  }
  
  public function getInfoTypes()
  {
    return $this->infoTypes;
  }
  
  public function setRedactConfig(RedactConfig $redactConfig)
  {
    $this->redactConfig = $redactConfig;
  }
  
  public function getRedactConfig()
  {
    return $this->redactConfig;
  }
  
  public function setReplaceWithInfoTypeConfig(ReplaceWithInfoTypeConfig $replaceWithInfoTypeConfig)
  {
    $this->replaceWithInfoTypeConfig = $replaceWithInfoTypeConfig;
  }
  
  public function getReplaceWithInfoTypeConfig()
  {
    return $this->replaceWithInfoTypeConfig;
  }
}


class_alias(InfoTypeTransformation::class, 'Google_Service_CloudHealthcare_InfoTypeTransformation');
