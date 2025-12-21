<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1alphaIdentityMappingEntryOperationMetadata extends \Google\Model
{
  
  public $failureCount;
  
  public $successCount;
  
  public $totalCount;

  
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
  
  public function setTotalCount($totalCount)
  {
    $this->totalCount = $totalCount;
  }
  
  public function getTotalCount()
  {
    return $this->totalCount;
  }
}


class_alias(GoogleCloudDiscoveryengineV1alphaIdentityMappingEntryOperationMetadata::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1alphaIdentityMappingEntryOperationMetadata');
