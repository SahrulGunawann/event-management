<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1DeleteFeatureValuesResponseSelectEntity extends \Google\Model
{
  
  public $offlineStorageDeletedEntityRowCount;
  
  public $onlineStorageDeletedEntityCount;

  
  public function setOfflineStorageDeletedEntityRowCount($offlineStorageDeletedEntityRowCount)
  {
    $this->offlineStorageDeletedEntityRowCount = $offlineStorageDeletedEntityRowCount;
  }
  
  public function getOfflineStorageDeletedEntityRowCount()
  {
    return $this->offlineStorageDeletedEntityRowCount;
  }
  
  public function setOnlineStorageDeletedEntityCount($onlineStorageDeletedEntityCount)
  {
    $this->onlineStorageDeletedEntityCount = $onlineStorageDeletedEntityCount;
  }
  
  public function getOnlineStorageDeletedEntityCount()
  {
    return $this->onlineStorageDeletedEntityCount;
  }
}


class_alias(GoogleCloudAiplatformV1DeleteFeatureValuesResponseSelectEntity::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1DeleteFeatureValuesResponseSelectEntity');
