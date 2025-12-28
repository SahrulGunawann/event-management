<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1ExportFeatureValuesRequest extends \Google\Collection
{
  protected $collection_key = 'settings';
  protected $destinationType = GoogleCloudAiplatformV1FeatureValueDestination::class;
  protected $destinationDataType = '';
  protected $featureSelectorType = GoogleCloudAiplatformV1FeatureSelector::class;
  protected $featureSelectorDataType = '';
  protected $fullExportType = GoogleCloudAiplatformV1ExportFeatureValuesRequestFullExport::class;
  protected $fullExportDataType = '';
  protected $settingsType = GoogleCloudAiplatformV1DestinationFeatureSetting::class;
  protected $settingsDataType = 'array';
  protected $snapshotExportType = GoogleCloudAiplatformV1ExportFeatureValuesRequestSnapshotExport::class;
  protected $snapshotExportDataType = '';

  
  public function setDestination(GoogleCloudAiplatformV1FeatureValueDestination $destination)
  {
    $this->destination = $destination;
  }
  
  public function getDestination()
  {
    return $this->destination;
  }
  
  public function setFeatureSelector(GoogleCloudAiplatformV1FeatureSelector $featureSelector)
  {
    $this->featureSelector = $featureSelector;
  }
  
  public function getFeatureSelector()
  {
    return $this->featureSelector;
  }
  
  public function setFullExport(GoogleCloudAiplatformV1ExportFeatureValuesRequestFullExport $fullExport)
  {
    $this->fullExport = $fullExport;
  }
  
  public function getFullExport()
  {
    return $this->fullExport;
  }
  
  public function setSettings($settings)
  {
    $this->settings = $settings;
  }
  
  public function getSettings()
  {
    return $this->settings;
  }
  
  public function setSnapshotExport(GoogleCloudAiplatformV1ExportFeatureValuesRequestSnapshotExport $snapshotExport)
  {
    $this->snapshotExport = $snapshotExport;
  }
  
  public function getSnapshotExport()
  {
    return $this->snapshotExport;
  }
}


class_alias(GoogleCloudAiplatformV1ExportFeatureValuesRequest::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1ExportFeatureValuesRequest');
