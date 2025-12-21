<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1alphaDataStoreBillingEstimation extends \Google\Model
{
  
  public $structuredDataSize;
  
  public $structuredDataUpdateTime;
  
  public $unstructuredDataSize;
  
  public $unstructuredDataUpdateTime;
  
  public $websiteDataSize;
  
  public $websiteDataUpdateTime;

  
  public function setStructuredDataSize($structuredDataSize)
  {
    $this->structuredDataSize = $structuredDataSize;
  }
  
  public function getStructuredDataSize()
  {
    return $this->structuredDataSize;
  }
  
  public function setStructuredDataUpdateTime($structuredDataUpdateTime)
  {
    $this->structuredDataUpdateTime = $structuredDataUpdateTime;
  }
  
  public function getStructuredDataUpdateTime()
  {
    return $this->structuredDataUpdateTime;
  }
  
  public function setUnstructuredDataSize($unstructuredDataSize)
  {
    $this->unstructuredDataSize = $unstructuredDataSize;
  }
  
  public function getUnstructuredDataSize()
  {
    return $this->unstructuredDataSize;
  }
  
  public function setUnstructuredDataUpdateTime($unstructuredDataUpdateTime)
  {
    $this->unstructuredDataUpdateTime = $unstructuredDataUpdateTime;
  }
  
  public function getUnstructuredDataUpdateTime()
  {
    return $this->unstructuredDataUpdateTime;
  }
  
  public function setWebsiteDataSize($websiteDataSize)
  {
    $this->websiteDataSize = $websiteDataSize;
  }
  
  public function getWebsiteDataSize()
  {
    return $this->websiteDataSize;
  }
  
  public function setWebsiteDataUpdateTime($websiteDataUpdateTime)
  {
    $this->websiteDataUpdateTime = $websiteDataUpdateTime;
  }
  
  public function getWebsiteDataUpdateTime()
  {
    return $this->websiteDataUpdateTime;
  }
}


class_alias(GoogleCloudDiscoveryengineV1alphaDataStoreBillingEstimation::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1alphaDataStoreBillingEstimation');
