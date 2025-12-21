<?php


namespace Google\Service\Walletobjects;

class FrequentFlyerInfo extends \Google\Model
{
  
  public $frequentFlyerNumber;
  protected $frequentFlyerProgramNameType = LocalizedString::class;
  protected $frequentFlyerProgramNameDataType = '';
  
  public $kind;

  
  public function setFrequentFlyerNumber($frequentFlyerNumber)
  {
    $this->frequentFlyerNumber = $frequentFlyerNumber;
  }
  
  public function getFrequentFlyerNumber()
  {
    return $this->frequentFlyerNumber;
  }
  
  public function setFrequentFlyerProgramName(LocalizedString $frequentFlyerProgramName)
  {
    $this->frequentFlyerProgramName = $frequentFlyerProgramName;
  }
  
  public function getFrequentFlyerProgramName()
  {
    return $this->frequentFlyerProgramName;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
}


class_alias(FrequentFlyerInfo::class, 'Google_Service_Walletobjects_FrequentFlyerInfo');
