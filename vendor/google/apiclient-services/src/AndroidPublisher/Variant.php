<?php


namespace Google\Service\AndroidPublisher;

class Variant extends \Google\Model
{
  protected $deviceSpecType = DeviceSpec::class;
  protected $deviceSpecDataType = '';
  protected $optionsType = SystemApkOptions::class;
  protected $optionsDataType = '';
  
  public $variantId;

  
  public function setDeviceSpec(DeviceSpec $deviceSpec)
  {
    $this->deviceSpec = $deviceSpec;
  }
  
  public function getDeviceSpec()
  {
    return $this->deviceSpec;
  }
  
  public function setOptions(SystemApkOptions $options)
  {
    $this->options = $options;
  }
  
  public function getOptions()
  {
    return $this->options;
  }
  
  public function setVariantId($variantId)
  {
    $this->variantId = $variantId;
  }
  
  public function getVariantId()
  {
    return $this->variantId;
  }
}


class_alias(Variant::class, 'Google_Service_AndroidPublisher_Variant');
