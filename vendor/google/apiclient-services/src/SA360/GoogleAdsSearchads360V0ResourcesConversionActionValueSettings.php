<?php


namespace Google\Service\SA360;

class GoogleAdsSearchads360V0ResourcesConversionActionValueSettings extends \Google\Model
{
  
  public $alwaysUseDefaultValue;
  
  public $defaultCurrencyCode;
  
  public $defaultValue;

  
  public function setAlwaysUseDefaultValue($alwaysUseDefaultValue)
  {
    $this->alwaysUseDefaultValue = $alwaysUseDefaultValue;
  }
  
  public function getAlwaysUseDefaultValue()
  {
    return $this->alwaysUseDefaultValue;
  }
  
  public function setDefaultCurrencyCode($defaultCurrencyCode)
  {
    $this->defaultCurrencyCode = $defaultCurrencyCode;
  }
  
  public function getDefaultCurrencyCode()
  {
    return $this->defaultCurrencyCode;
  }
  public function setDefaultValue($defaultValue)
  {
    $this->defaultValue = $defaultValue;
  }
  public function getDefaultValue()
  {
    return $this->defaultValue;
  }
}


class_alias(GoogleAdsSearchads360V0ResourcesConversionActionValueSettings::class, 'Google_Service_SA360_GoogleAdsSearchads360V0ResourcesConversionActionValueSettings');
