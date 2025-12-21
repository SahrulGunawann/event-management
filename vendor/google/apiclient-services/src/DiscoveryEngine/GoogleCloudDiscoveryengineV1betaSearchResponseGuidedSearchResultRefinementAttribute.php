<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1betaSearchResponseGuidedSearchResultRefinementAttribute extends \Google\Model
{
  
  public $attributeKey;
  
  public $attributeValue;

  
  public function setAttributeKey($attributeKey)
  {
    $this->attributeKey = $attributeKey;
  }
  
  public function getAttributeKey()
  {
    return $this->attributeKey;
  }
  
  public function setAttributeValue($attributeValue)
  {
    $this->attributeValue = $attributeValue;
  }
  
  public function getAttributeValue()
  {
    return $this->attributeValue;
  }
}


class_alias(GoogleCloudDiscoveryengineV1betaSearchResponseGuidedSearchResultRefinementAttribute::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1betaSearchResponseGuidedSearchResultRefinementAttribute');
