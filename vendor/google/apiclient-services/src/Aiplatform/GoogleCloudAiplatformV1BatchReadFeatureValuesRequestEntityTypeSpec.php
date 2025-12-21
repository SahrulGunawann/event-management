<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1BatchReadFeatureValuesRequestEntityTypeSpec extends \Google\Collection
{
  protected $collection_key = 'settings';
  
  public $entityTypeId;
  protected $featureSelectorType = GoogleCloudAiplatformV1FeatureSelector::class;
  protected $featureSelectorDataType = '';
  protected $settingsType = GoogleCloudAiplatformV1DestinationFeatureSetting::class;
  protected $settingsDataType = 'array';

  
  public function setEntityTypeId($entityTypeId)
  {
    $this->entityTypeId = $entityTypeId;
  }
  
  public function getEntityTypeId()
  {
    return $this->entityTypeId;
  }
  
  public function setFeatureSelector(GoogleCloudAiplatformV1FeatureSelector $featureSelector)
  {
    $this->featureSelector = $featureSelector;
  }
  
  public function getFeatureSelector()
  {
    return $this->featureSelector;
  }
  
  public function setSettings($settings)
  {
    $this->settings = $settings;
  }
  
  public function getSettings()
  {
    return $this->settings;
  }
}


class_alias(GoogleCloudAiplatformV1BatchReadFeatureValuesRequestEntityTypeSpec::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1BatchReadFeatureValuesRequestEntityTypeSpec');
