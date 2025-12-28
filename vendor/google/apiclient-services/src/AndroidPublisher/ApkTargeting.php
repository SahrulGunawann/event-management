<?php


namespace Google\Service\AndroidPublisher;

class ApkTargeting extends \Google\Model
{
  protected $abiTargetingType = AbiTargeting::class;
  protected $abiTargetingDataType = '';
  protected $languageTargetingType = LanguageTargeting::class;
  protected $languageTargetingDataType = '';
  protected $multiAbiTargetingType = MultiAbiTargeting::class;
  protected $multiAbiTargetingDataType = '';
  protected $screenDensityTargetingType = ScreenDensityTargeting::class;
  protected $screenDensityTargetingDataType = '';
  protected $sdkVersionTargetingType = SdkVersionTargeting::class;
  protected $sdkVersionTargetingDataType = '';
  protected $textureCompressionFormatTargetingType = TextureCompressionFormatTargeting::class;
  protected $textureCompressionFormatTargetingDataType = '';

  
  public function setAbiTargeting(AbiTargeting $abiTargeting)
  {
    $this->abiTargeting = $abiTargeting;
  }
  
  public function getAbiTargeting()
  {
    return $this->abiTargeting;
  }
  
  public function setLanguageTargeting(LanguageTargeting $languageTargeting)
  {
    $this->languageTargeting = $languageTargeting;
  }
  
  public function getLanguageTargeting()
  {
    return $this->languageTargeting;
  }
  
  public function setMultiAbiTargeting(MultiAbiTargeting $multiAbiTargeting)
  {
    $this->multiAbiTargeting = $multiAbiTargeting;
  }
  
  public function getMultiAbiTargeting()
  {
    return $this->multiAbiTargeting;
  }
  
  public function setScreenDensityTargeting(ScreenDensityTargeting $screenDensityTargeting)
  {
    $this->screenDensityTargeting = $screenDensityTargeting;
  }
  
  public function getScreenDensityTargeting()
  {
    return $this->screenDensityTargeting;
  }
  
  public function setSdkVersionTargeting(SdkVersionTargeting $sdkVersionTargeting)
  {
    $this->sdkVersionTargeting = $sdkVersionTargeting;
  }
  
  public function getSdkVersionTargeting()
  {
    return $this->sdkVersionTargeting;
  }
  
  public function setTextureCompressionFormatTargeting(TextureCompressionFormatTargeting $textureCompressionFormatTargeting)
  {
    $this->textureCompressionFormatTargeting = $textureCompressionFormatTargeting;
  }
  
  public function getTextureCompressionFormatTargeting()
  {
    return $this->textureCompressionFormatTargeting;
  }
}


class_alias(ApkTargeting::class, 'Google_Service_AndroidPublisher_ApkTargeting');
