<?php


namespace Google\Service\AndroidPublisher;

class ScreenDensity extends \Google\Model
{
  
  public const DENSITY_ALIAS_DENSITY_UNSPECIFIED = 'DENSITY_UNSPECIFIED';
  
  public const DENSITY_ALIAS_NODPI = 'NODPI';
  
  public const DENSITY_ALIAS_LDPI = 'LDPI';
  
  public const DENSITY_ALIAS_MDPI = 'MDPI';
  
  public const DENSITY_ALIAS_TVDPI = 'TVDPI';
  
  public const DENSITY_ALIAS_HDPI = 'HDPI';
  
  public const DENSITY_ALIAS_XHDPI = 'XHDPI';
  
  public const DENSITY_ALIAS_XXHDPI = 'XXHDPI';
  
  public const DENSITY_ALIAS_XXXHDPI = 'XXXHDPI';
  
  public $densityAlias;
  
  public $densityDpi;

  
  public function setDensityAlias($densityAlias)
  {
    $this->densityAlias = $densityAlias;
  }
  
  public function getDensityAlias()
  {
    return $this->densityAlias;
  }
  
  public function setDensityDpi($densityDpi)
  {
    $this->densityDpi = $densityDpi;
  }
  
  public function getDensityDpi()
  {
    return $this->densityDpi;
  }
}


class_alias(ScreenDensity::class, 'Google_Service_AndroidPublisher_ScreenDensity');
