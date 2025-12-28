<?php


namespace Google\Service\CloudRetail;

class GoogleCloudRetailV2CatalogAttribute extends \Google\Model
{
  
  public const DYNAMIC_FACETABLE_OPTION_DYNAMIC_FACETABLE_OPTION_UNSPECIFIED = 'DYNAMIC_FACETABLE_OPTION_UNSPECIFIED';
  
  public const DYNAMIC_FACETABLE_OPTION_DYNAMIC_FACETABLE_ENABLED = 'DYNAMIC_FACETABLE_ENABLED';
  
  public const DYNAMIC_FACETABLE_OPTION_DYNAMIC_FACETABLE_DISABLED = 'DYNAMIC_FACETABLE_DISABLED';
  
  public const EXACT_SEARCHABLE_OPTION_EXACT_SEARCHABLE_OPTION_UNSPECIFIED = 'EXACT_SEARCHABLE_OPTION_UNSPECIFIED';
  
  public const EXACT_SEARCHABLE_OPTION_EXACT_SEARCHABLE_ENABLED = 'EXACT_SEARCHABLE_ENABLED';
  
  public const EXACT_SEARCHABLE_OPTION_EXACT_SEARCHABLE_DISABLED = 'EXACT_SEARCHABLE_DISABLED';
  
  public const INDEXABLE_OPTION_INDEXABLE_OPTION_UNSPECIFIED = 'INDEXABLE_OPTION_UNSPECIFIED';
  
  public const INDEXABLE_OPTION_INDEXABLE_ENABLED = 'INDEXABLE_ENABLED';
  
  public const INDEXABLE_OPTION_INDEXABLE_DISABLED = 'INDEXABLE_DISABLED';
  
  public const RETRIEVABLE_OPTION_RETRIEVABLE_OPTION_UNSPECIFIED = 'RETRIEVABLE_OPTION_UNSPECIFIED';
  
  public const RETRIEVABLE_OPTION_RETRIEVABLE_ENABLED = 'RETRIEVABLE_ENABLED';
  
  public const RETRIEVABLE_OPTION_RETRIEVABLE_DISABLED = 'RETRIEVABLE_DISABLED';
  
  public const SEARCHABLE_OPTION_SEARCHABLE_OPTION_UNSPECIFIED = 'SEARCHABLE_OPTION_UNSPECIFIED';
  
  public const SEARCHABLE_OPTION_SEARCHABLE_ENABLED = 'SEARCHABLE_ENABLED';
  
  public const SEARCHABLE_OPTION_SEARCHABLE_DISABLED = 'SEARCHABLE_DISABLED';
  
  public const TYPE_UNKNOWN = 'UNKNOWN';
  
  public const TYPE_TEXTUAL = 'TEXTUAL';
  
  public const TYPE_NUMERICAL = 'NUMERICAL';
  
  public $dynamicFacetableOption;
  
  public $exactSearchableOption;
  protected $facetConfigType = GoogleCloudRetailV2CatalogAttributeFacetConfig::class;
  protected $facetConfigDataType = '';
  
  public $inUse;
  
  public $indexableOption;
  
  public $key;
  
  public $retrievableOption;
  
  public $searchableOption;
  
  public $type;

  
  public function setDynamicFacetableOption($dynamicFacetableOption)
  {
    $this->dynamicFacetableOption = $dynamicFacetableOption;
  }
  
  public function getDynamicFacetableOption()
  {
    return $this->dynamicFacetableOption;
  }
  
  public function setExactSearchableOption($exactSearchableOption)
  {
    $this->exactSearchableOption = $exactSearchableOption;
  }
  
  public function getExactSearchableOption()
  {
    return $this->exactSearchableOption;
  }
  
  public function setFacetConfig(GoogleCloudRetailV2CatalogAttributeFacetConfig $facetConfig)
  {
    $this->facetConfig = $facetConfig;
  }
  
  public function getFacetConfig()
  {
    return $this->facetConfig;
  }
  
  public function setInUse($inUse)
  {
    $this->inUse = $inUse;
  }
  
  public function getInUse()
  {
    return $this->inUse;
  }
  
  public function setIndexableOption($indexableOption)
  {
    $this->indexableOption = $indexableOption;
  }
  
  public function getIndexableOption()
  {
    return $this->indexableOption;
  }
  
  public function setKey($key)
  {
    $this->key = $key;
  }
  
  public function getKey()
  {
    return $this->key;
  }
  
  public function setRetrievableOption($retrievableOption)
  {
    $this->retrievableOption = $retrievableOption;
  }
  
  public function getRetrievableOption()
  {
    return $this->retrievableOption;
  }
  
  public function setSearchableOption($searchableOption)
  {
    $this->searchableOption = $searchableOption;
  }
  
  public function getSearchableOption()
  {
    return $this->searchableOption;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
}


class_alias(GoogleCloudRetailV2CatalogAttribute::class, 'Google_Service_CloudRetail_GoogleCloudRetailV2CatalogAttribute');
