<?php


namespace Google\Service\VMMigrationService;

class ImageImportOsAdaptationParameters extends \Google\Collection
{
  
  public const BOOT_CONVERSION_BOOT_CONVERSION_UNSPECIFIED = 'BOOT_CONVERSION_UNSPECIFIED';
  
  public const BOOT_CONVERSION_NONE = 'NONE';
  
  public const BOOT_CONVERSION_BIOS_TO_EFI = 'BIOS_TO_EFI';
  
  public const LICENSE_TYPE_COMPUTE_ENGINE_LICENSE_TYPE_DEFAULT = 'COMPUTE_ENGINE_LICENSE_TYPE_DEFAULT';
  
  public const LICENSE_TYPE_COMPUTE_ENGINE_LICENSE_TYPE_PAYG = 'COMPUTE_ENGINE_LICENSE_TYPE_PAYG';
  
  public const LICENSE_TYPE_COMPUTE_ENGINE_LICENSE_TYPE_BYOL = 'COMPUTE_ENGINE_LICENSE_TYPE_BYOL';
  protected $collection_key = 'adaptationModifiers';
  protected $adaptationModifiersType = AdaptationModifier::class;
  protected $adaptationModifiersDataType = 'array';
  
  public $bootConversion;
  
  public $generalize;
  
  public $licenseType;

  
  public function setAdaptationModifiers($adaptationModifiers)
  {
    $this->adaptationModifiers = $adaptationModifiers;
  }
  
  public function getAdaptationModifiers()
  {
    return $this->adaptationModifiers;
  }
  
  public function setBootConversion($bootConversion)
  {
    $this->bootConversion = $bootConversion;
  }
  
  public function getBootConversion()
  {
    return $this->bootConversion;
  }
  
  public function setGeneralize($generalize)
  {
    $this->generalize = $generalize;
  }
  
  public function getGeneralize()
  {
    return $this->generalize;
  }
  
  public function setLicenseType($licenseType)
  {
    $this->licenseType = $licenseType;
  }
  
  public function getLicenseType()
  {
    return $this->licenseType;
  }
}


class_alias(ImageImportOsAdaptationParameters::class, 'Google_Service_VMMigrationService_ImageImportOsAdaptationParameters');
