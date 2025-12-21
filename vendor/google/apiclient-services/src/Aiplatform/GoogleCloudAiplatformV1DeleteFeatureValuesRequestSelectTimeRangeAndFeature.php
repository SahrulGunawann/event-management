<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1DeleteFeatureValuesRequestSelectTimeRangeAndFeature extends \Google\Model
{
  protected $featureSelectorType = GoogleCloudAiplatformV1FeatureSelector::class;
  protected $featureSelectorDataType = '';
  
  public $skipOnlineStorageDelete;
  protected $timeRangeType = GoogleTypeInterval::class;
  protected $timeRangeDataType = '';

  
  public function setFeatureSelector(GoogleCloudAiplatformV1FeatureSelector $featureSelector)
  {
    $this->featureSelector = $featureSelector;
  }
  
  public function getFeatureSelector()
  {
    return $this->featureSelector;
  }
  
  public function setSkipOnlineStorageDelete($skipOnlineStorageDelete)
  {
    $this->skipOnlineStorageDelete = $skipOnlineStorageDelete;
  }
  
  public function getSkipOnlineStorageDelete()
  {
    return $this->skipOnlineStorageDelete;
  }
  
  public function setTimeRange(GoogleTypeInterval $timeRange)
  {
    $this->timeRange = $timeRange;
  }
  
  public function getTimeRange()
  {
    return $this->timeRange;
  }
}


class_alias(GoogleCloudAiplatformV1DeleteFeatureValuesRequestSelectTimeRangeAndFeature::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1DeleteFeatureValuesRequestSelectTimeRangeAndFeature');
