<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1DeleteFeatureValuesResponseSelectTimeRangeAndFeature extends \Google\Model
{
  
  public $impactedFeatureCount;
  
  public $offlineStorageModifiedEntityRowCount;
  
  public $onlineStorageModifiedEntityCount;

  
  public function setImpactedFeatureCount($impactedFeatureCount)
  {
    $this->impactedFeatureCount = $impactedFeatureCount;
  }
  
  public function getImpactedFeatureCount()
  {
    return $this->impactedFeatureCount;
  }
  
  public function setOfflineStorageModifiedEntityRowCount($offlineStorageModifiedEntityRowCount)
  {
    $this->offlineStorageModifiedEntityRowCount = $offlineStorageModifiedEntityRowCount;
  }
  
  public function getOfflineStorageModifiedEntityRowCount()
  {
    return $this->offlineStorageModifiedEntityRowCount;
  }
  
  public function setOnlineStorageModifiedEntityCount($onlineStorageModifiedEntityCount)
  {
    $this->onlineStorageModifiedEntityCount = $onlineStorageModifiedEntityCount;
  }
  
  public function getOnlineStorageModifiedEntityCount()
  {
    return $this->onlineStorageModifiedEntityCount;
  }
}


class_alias(GoogleCloudAiplatformV1DeleteFeatureValuesResponseSelectTimeRangeAndFeature::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1DeleteFeatureValuesResponseSelectTimeRangeAndFeature');
