<?php


namespace Google\Service\AIPlatformNotebooks;

class Config extends \Google\Collection
{
  protected $collection_key = 'availableImages';
  protected $availableImagesType = ImageRelease::class;
  protected $availableImagesDataType = 'array';
  protected $defaultValuesType = DefaultValues::class;
  protected $defaultValuesDataType = '';
  
  public $disableWorkbenchLegacyCreation;
  protected $supportedValuesType = SupportedValues::class;
  protected $supportedValuesDataType = '';

  
  public function setAvailableImages($availableImages)
  {
    $this->availableImages = $availableImages;
  }
  
  public function getAvailableImages()
  {
    return $this->availableImages;
  }
  
  public function setDefaultValues(DefaultValues $defaultValues)
  {
    $this->defaultValues = $defaultValues;
  }
  
  public function getDefaultValues()
  {
    return $this->defaultValues;
  }
  
  public function setDisableWorkbenchLegacyCreation($disableWorkbenchLegacyCreation)
  {
    $this->disableWorkbenchLegacyCreation = $disableWorkbenchLegacyCreation;
  }
  
  public function getDisableWorkbenchLegacyCreation()
  {
    return $this->disableWorkbenchLegacyCreation;
  }
  
  public function setSupportedValues(SupportedValues $supportedValues)
  {
    $this->supportedValues = $supportedValues;
  }
  
  public function getSupportedValues()
  {
    return $this->supportedValues;
  }
}


class_alias(Config::class, 'Google_Service_AIPlatformNotebooks_Config');
