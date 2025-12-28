<?php


namespace Google\Service\CloudRetail;

class GoogleCloudRetailV2CatalogAttributeFacetConfig extends \Google\Collection
{
  protected $collection_key = 'mergedFacetValues';
  protected $facetIntervalsType = GoogleCloudRetailV2Interval::class;
  protected $facetIntervalsDataType = 'array';
  protected $ignoredFacetValuesType = GoogleCloudRetailV2CatalogAttributeFacetConfigIgnoredFacetValues::class;
  protected $ignoredFacetValuesDataType = 'array';
  protected $mergedFacetType = GoogleCloudRetailV2CatalogAttributeFacetConfigMergedFacet::class;
  protected $mergedFacetDataType = '';
  protected $mergedFacetValuesType = GoogleCloudRetailV2CatalogAttributeFacetConfigMergedFacetValue::class;
  protected $mergedFacetValuesDataType = 'array';
  protected $rerankConfigType = GoogleCloudRetailV2CatalogAttributeFacetConfigRerankConfig::class;
  protected $rerankConfigDataType = '';

  
  public function setFacetIntervals($facetIntervals)
  {
    $this->facetIntervals = $facetIntervals;
  }
  
  public function getFacetIntervals()
  {
    return $this->facetIntervals;
  }
  
  public function setIgnoredFacetValues($ignoredFacetValues)
  {
    $this->ignoredFacetValues = $ignoredFacetValues;
  }
  
  public function getIgnoredFacetValues()
  {
    return $this->ignoredFacetValues;
  }
  
  public function setMergedFacet(GoogleCloudRetailV2CatalogAttributeFacetConfigMergedFacet $mergedFacet)
  {
    $this->mergedFacet = $mergedFacet;
  }
  
  public function getMergedFacet()
  {
    return $this->mergedFacet;
  }
  
  public function setMergedFacetValues($mergedFacetValues)
  {
    $this->mergedFacetValues = $mergedFacetValues;
  }
  
  public function getMergedFacetValues()
  {
    return $this->mergedFacetValues;
  }
  
  public function setRerankConfig(GoogleCloudRetailV2CatalogAttributeFacetConfigRerankConfig $rerankConfig)
  {
    $this->rerankConfig = $rerankConfig;
  }
  
  public function getRerankConfig()
  {
    return $this->rerankConfig;
  }
}


class_alias(GoogleCloudRetailV2CatalogAttributeFacetConfig::class, 'Google_Service_CloudRetail_GoogleCloudRetailV2CatalogAttributeFacetConfig');
