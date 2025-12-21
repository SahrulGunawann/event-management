<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1alphaSearchRequestFacetSpec extends \Google\Collection
{
  protected $collection_key = 'excludedFilterKeys';
  
  public $enableDynamicPosition;
  
  public $excludedFilterKeys;
  protected $facetKeyType = GoogleCloudDiscoveryengineV1alphaSearchRequestFacetSpecFacetKey::class;
  protected $facetKeyDataType = '';
  
  public $limit;

  
  public function setEnableDynamicPosition($enableDynamicPosition)
  {
    $this->enableDynamicPosition = $enableDynamicPosition;
  }
  
  public function getEnableDynamicPosition()
  {
    return $this->enableDynamicPosition;
  }
  
  public function setExcludedFilterKeys($excludedFilterKeys)
  {
    $this->excludedFilterKeys = $excludedFilterKeys;
  }
  
  public function getExcludedFilterKeys()
  {
    return $this->excludedFilterKeys;
  }
  
  public function setFacetKey(GoogleCloudDiscoveryengineV1alphaSearchRequestFacetSpecFacetKey $facetKey)
  {
    $this->facetKey = $facetKey;
  }
  
  public function getFacetKey()
  {
    return $this->facetKey;
  }
  
  public function setLimit($limit)
  {
    $this->limit = $limit;
  }
  
  public function getLimit()
  {
    return $this->limit;
  }
}


class_alias(GoogleCloudDiscoveryengineV1alphaSearchRequestFacetSpec::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1alphaSearchRequestFacetSpec');
