<?php


namespace Google\Service\AirQuality;

class Pollutant extends \Google\Model
{
  protected $additionalInfoType = AdditionalInfo::class;
  protected $additionalInfoDataType = '';
  
  public $code;
  protected $concentrationType = Concentration::class;
  protected $concentrationDataType = '';
  
  public $displayName;
  
  public $fullName;

  
  public function setAdditionalInfo(AdditionalInfo $additionalInfo)
  {
    $this->additionalInfo = $additionalInfo;
  }
  
  public function getAdditionalInfo()
  {
    return $this->additionalInfo;
  }
  
  public function setCode($code)
  {
    $this->code = $code;
  }
  
  public function getCode()
  {
    return $this->code;
  }
  
  public function setConcentration(Concentration $concentration)
  {
    $this->concentration = $concentration;
  }
  
  public function getConcentration()
  {
    return $this->concentration;
  }
  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setFullName($fullName)
  {
    $this->fullName = $fullName;
  }
  
  public function getFullName()
  {
    return $this->fullName;
  }
}


class_alias(Pollutant::class, 'Google_Service_AirQuality_Pollutant');
