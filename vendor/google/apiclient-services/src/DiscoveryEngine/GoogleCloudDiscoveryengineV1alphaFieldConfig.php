<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1alphaFieldConfig extends \Google\Collection
{
  
  public const COMPLETABLE_OPTION_COMPLETABLE_OPTION_UNSPECIFIED = 'COMPLETABLE_OPTION_UNSPECIFIED';
  
  public const COMPLETABLE_OPTION_COMPLETABLE_ENABLED = 'COMPLETABLE_ENABLED';
  
  public const COMPLETABLE_OPTION_COMPLETABLE_DISABLED = 'COMPLETABLE_DISABLED';
  
  public const DYNAMIC_FACETABLE_OPTION_DYNAMIC_FACETABLE_OPTION_UNSPECIFIED = 'DYNAMIC_FACETABLE_OPTION_UNSPECIFIED';
  
  public const DYNAMIC_FACETABLE_OPTION_DYNAMIC_FACETABLE_ENABLED = 'DYNAMIC_FACETABLE_ENABLED';
  
  public const DYNAMIC_FACETABLE_OPTION_DYNAMIC_FACETABLE_DISABLED = 'DYNAMIC_FACETABLE_DISABLED';
  
  public const FIELD_TYPE_FIELD_TYPE_UNSPECIFIED = 'FIELD_TYPE_UNSPECIFIED';
  
  public const FIELD_TYPE_OBJECT = 'OBJECT';
  
  public const FIELD_TYPE_STRING = 'STRING';
  
  public const FIELD_TYPE_NUMBER = 'NUMBER';
  
  public const FIELD_TYPE_INTEGER = 'INTEGER';
  
  public const FIELD_TYPE_BOOLEAN = 'BOOLEAN';
  
  public const FIELD_TYPE_GEOLOCATION = 'GEOLOCATION';
  
  public const FIELD_TYPE_DATETIME = 'DATETIME';
  
  public const INDEXABLE_OPTION_INDEXABLE_OPTION_UNSPECIFIED = 'INDEXABLE_OPTION_UNSPECIFIED';
  
  public const INDEXABLE_OPTION_INDEXABLE_ENABLED = 'INDEXABLE_ENABLED';
  
  public const INDEXABLE_OPTION_INDEXABLE_DISABLED = 'INDEXABLE_DISABLED';
  
  public const RECS_FILTERABLE_OPTION_FILTERABLE_OPTION_UNSPECIFIED = 'FILTERABLE_OPTION_UNSPECIFIED';
  
  public const RECS_FILTERABLE_OPTION_FILTERABLE_ENABLED = 'FILTERABLE_ENABLED';
  
  public const RECS_FILTERABLE_OPTION_FILTERABLE_DISABLED = 'FILTERABLE_DISABLED';
  
  public const RETRIEVABLE_OPTION_RETRIEVABLE_OPTION_UNSPECIFIED = 'RETRIEVABLE_OPTION_UNSPECIFIED';
  
  public const RETRIEVABLE_OPTION_RETRIEVABLE_ENABLED = 'RETRIEVABLE_ENABLED';
  
  public const RETRIEVABLE_OPTION_RETRIEVABLE_DISABLED = 'RETRIEVABLE_DISABLED';
  
  public const SEARCHABLE_OPTION_SEARCHABLE_OPTION_UNSPECIFIED = 'SEARCHABLE_OPTION_UNSPECIFIED';
  
  public const SEARCHABLE_OPTION_SEARCHABLE_ENABLED = 'SEARCHABLE_ENABLED';
  
  public const SEARCHABLE_OPTION_SEARCHABLE_DISABLED = 'SEARCHABLE_DISABLED';
  protected $collection_key = 'schemaOrgPaths';
  
  public $advancedSiteSearchDataSources;
  
  public $completableOption;
  
  public $dynamicFacetableOption;
  
  public $fieldPath;
  
  public $fieldType;
  
  public $indexableOption;
  
  public $keyPropertyType;
  
  public $metatagName;
  
  public $recsFilterableOption;
  
  public $retrievableOption;
  
  public $schemaOrgPaths;
  
  public $searchableOption;

  
  public function setAdvancedSiteSearchDataSources($advancedSiteSearchDataSources)
  {
    $this->advancedSiteSearchDataSources = $advancedSiteSearchDataSources;
  }
  
  public function getAdvancedSiteSearchDataSources()
  {
    return $this->advancedSiteSearchDataSources;
  }
  
  public function setCompletableOption($completableOption)
  {
    $this->completableOption = $completableOption;
  }
  
  public function getCompletableOption()
  {
    return $this->completableOption;
  }
  
  public function setDynamicFacetableOption($dynamicFacetableOption)
  {
    $this->dynamicFacetableOption = $dynamicFacetableOption;
  }
  
  public function getDynamicFacetableOption()
  {
    return $this->dynamicFacetableOption;
  }
  
  public function setFieldPath($fieldPath)
  {
    $this->fieldPath = $fieldPath;
  }
  
  public function getFieldPath()
  {
    return $this->fieldPath;
  }
  
  public function setFieldType($fieldType)
  {
    $this->fieldType = $fieldType;
  }
  
  public function getFieldType()
  {
    return $this->fieldType;
  }
  
  public function setIndexableOption($indexableOption)
  {
    $this->indexableOption = $indexableOption;
  }
  
  public function getIndexableOption()
  {
    return $this->indexableOption;
  }
  
  public function setKeyPropertyType($keyPropertyType)
  {
    $this->keyPropertyType = $keyPropertyType;
  }
  
  public function getKeyPropertyType()
  {
    return $this->keyPropertyType;
  }
  
  public function setMetatagName($metatagName)
  {
    $this->metatagName = $metatagName;
  }
  
  public function getMetatagName()
  {
    return $this->metatagName;
  }
  
  public function setRecsFilterableOption($recsFilterableOption)
  {
    $this->recsFilterableOption = $recsFilterableOption;
  }
  
  public function getRecsFilterableOption()
  {
    return $this->recsFilterableOption;
  }
  
  public function setRetrievableOption($retrievableOption)
  {
    $this->retrievableOption = $retrievableOption;
  }
  
  public function getRetrievableOption()
  {
    return $this->retrievableOption;
  }
  
  public function setSchemaOrgPaths($schemaOrgPaths)
  {
    $this->schemaOrgPaths = $schemaOrgPaths;
  }
  
  public function getSchemaOrgPaths()
  {
    return $this->schemaOrgPaths;
  }
  
  public function setSearchableOption($searchableOption)
  {
    $this->searchableOption = $searchableOption;
  }
  
  public function getSearchableOption()
  {
    return $this->searchableOption;
  }
}


class_alias(GoogleCloudDiscoveryengineV1alphaFieldConfig::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1alphaFieldConfig');
