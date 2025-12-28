<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1FeaturestoreMonitoringConfig extends \Google\Model
{
  protected $categoricalThresholdConfigType = GoogleCloudAiplatformV1FeaturestoreMonitoringConfigThresholdConfig::class;
  protected $categoricalThresholdConfigDataType = '';
  protected $importFeaturesAnalysisType = GoogleCloudAiplatformV1FeaturestoreMonitoringConfigImportFeaturesAnalysis::class;
  protected $importFeaturesAnalysisDataType = '';
  protected $numericalThresholdConfigType = GoogleCloudAiplatformV1FeaturestoreMonitoringConfigThresholdConfig::class;
  protected $numericalThresholdConfigDataType = '';
  protected $snapshotAnalysisType = GoogleCloudAiplatformV1FeaturestoreMonitoringConfigSnapshotAnalysis::class;
  protected $snapshotAnalysisDataType = '';

  
  public function setCategoricalThresholdConfig(GoogleCloudAiplatformV1FeaturestoreMonitoringConfigThresholdConfig $categoricalThresholdConfig)
  {
    $this->categoricalThresholdConfig = $categoricalThresholdConfig;
  }
  
  public function getCategoricalThresholdConfig()
  {
    return $this->categoricalThresholdConfig;
  }
  
  public function setImportFeaturesAnalysis(GoogleCloudAiplatformV1FeaturestoreMonitoringConfigImportFeaturesAnalysis $importFeaturesAnalysis)
  {
    $this->importFeaturesAnalysis = $importFeaturesAnalysis;
  }
  
  public function getImportFeaturesAnalysis()
  {
    return $this->importFeaturesAnalysis;
  }
  
  public function setNumericalThresholdConfig(GoogleCloudAiplatformV1FeaturestoreMonitoringConfigThresholdConfig $numericalThresholdConfig)
  {
    $this->numericalThresholdConfig = $numericalThresholdConfig;
  }
  
  public function getNumericalThresholdConfig()
  {
    return $this->numericalThresholdConfig;
  }
  
  public function setSnapshotAnalysis(GoogleCloudAiplatformV1FeaturestoreMonitoringConfigSnapshotAnalysis $snapshotAnalysis)
  {
    $this->snapshotAnalysis = $snapshotAnalysis;
  }
  
  public function getSnapshotAnalysis()
  {
    return $this->snapshotAnalysis;
  }
}


class_alias(GoogleCloudAiplatformV1FeaturestoreMonitoringConfig::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1FeaturestoreMonitoringConfig');
