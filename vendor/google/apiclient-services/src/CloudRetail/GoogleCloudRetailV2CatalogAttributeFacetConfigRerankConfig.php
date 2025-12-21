<?php


namespace Google\Service\CloudRetail;

class GoogleCloudRetailV2CatalogAttributeFacetConfigRerankConfig extends \Google\Collection
{
  protected $collection_key = 'facetValues';
  
  public $facetValues;
  
  public $rerankFacet;

  
  public function setFacetValues($facetValues)
  {
    $this->facetValues = $facetValues;
  }
  
  public function getFacetValues()
  {
    return $this->facetValues;
  }
  
  public function setRerankFacet($rerankFacet)
  {
    $this->rerankFacet = $rerankFacet;
  }
  
  public function getRerankFacet()
  {
    return $this->rerankFacet;
  }
}


class_alias(GoogleCloudRetailV2CatalogAttributeFacetConfigRerankConfig::class, 'Google_Service_CloudRetail_GoogleCloudRetailV2CatalogAttributeFacetConfigRerankConfig');
