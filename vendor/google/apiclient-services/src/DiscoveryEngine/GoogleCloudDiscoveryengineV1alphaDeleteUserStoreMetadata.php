<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1alphaDeleteUserStoreMetadata extends \Google\Model
{
  
  public $failureCount;
  
  public $successCount;

  
  public function setFailureCount($failureCount)
  {
    $this->failureCount = $failureCount;
  }
  
  public function getFailureCount()
  {
    return $this->failureCount;
  }
  
  public function setSuccessCount($successCount)
  {
    $this->successCount = $successCount;
  }
  
  public function getSuccessCount()
  {
    return $this->successCount;
  }
}


class_alias(GoogleCloudDiscoveryengineV1alphaDeleteUserStoreMetadata::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1alphaDeleteUserStoreMetadata');
