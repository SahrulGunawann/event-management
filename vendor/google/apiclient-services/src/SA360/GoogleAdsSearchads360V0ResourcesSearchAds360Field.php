<?php


namespace Google\Service\SA360;

class GoogleAdsSearchads360V0ResourcesSearchAds360Field extends \Google\Collection
{
  
  public const CATEGORY_UNSPECIFIED = 'UNSPECIFIED';
  
  public const CATEGORY_UNKNOWN = 'UNKNOWN';
  
  public const CATEGORY_RESOURCE = 'RESOURCE';
  
  public const CATEGORY_ATTRIBUTE = 'ATTRIBUTE';
  
  public const CATEGORY_SEGMENT = 'SEGMENT';
  
  public const CATEGORY_METRIC = 'METRIC';
  
  public const DATA_TYPE_UNSPECIFIED = 'UNSPECIFIED';
  
  public const DATA_TYPE_UNKNOWN = 'UNKNOWN';
  
  public const DATA_TYPE_BOOLEAN = 'BOOLEAN';
  
  public const DATA_TYPE_DATE = 'DATE';
  
  public const DATA_TYPE_DOUBLE = 'DOUBLE';
  
  public const DATA_TYPE_ENUM = 'ENUM';
  
  public const DATA_TYPE_FLOAT = 'FLOAT';
  
  public const DATA_TYPE_INT32 = 'INT32';
  
  public const DATA_TYPE_INT64 = 'INT64';
  
  public const DATA_TYPE_MESSAGE = 'MESSAGE';
  
  public const DATA_TYPE_RESOURCE_NAME = 'RESOURCE_NAME';
  
  public const DATA_TYPE_STRING = 'STRING';
  
  public const DATA_TYPE_UINT64 = 'UINT64';
  protected $collection_key = 'selectableWith';
  
  public $attributeResources;
  
  public $category;
  
  public $dataType;
  
  public $enumValues;
  
  public $filterable;
  
  public $isRepeated;
  
  public $metrics;
  
  public $name;
  
  public $resourceName;
  
  public $segments;
  
  public $selectable;
  
  public $selectableWith;
  
  public $sortable;
  
  public $typeUrl;

  
  public function setAttributeResources($attributeResources)
  {
    $this->attributeResources = $attributeResources;
  }
  
  public function getAttributeResources()
  {
    return $this->attributeResources;
  }
  
  public function setCategory($category)
  {
    $this->category = $category;
  }
  
  public function getCategory()
  {
    return $this->category;
  }
  
  public function setDataType($dataType)
  {
    $this->dataType = $dataType;
  }
  
  public function getDataType()
  {
    return $this->dataType;
  }
  
  public function setEnumValues($enumValues)
  {
    $this->enumValues = $enumValues;
  }
  
  public function getEnumValues()
  {
    return $this->enumValues;
  }
  
  public function setFilterable($filterable)
  {
    $this->filterable = $filterable;
  }
  
  public function getFilterable()
  {
    return $this->filterable;
  }
  
  public function setIsRepeated($isRepeated)
  {
    $this->isRepeated = $isRepeated;
  }
  
  public function getIsRepeated()
  {
    return $this->isRepeated;
  }
  
  public function setMetrics($metrics)
  {
    $this->metrics = $metrics;
  }
  
  public function getMetrics()
  {
    return $this->metrics;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setResourceName($resourceName)
  {
    $this->resourceName = $resourceName;
  }
  
  public function getResourceName()
  {
    return $this->resourceName;
  }
  
  public function setSegments($segments)
  {
    $this->segments = $segments;
  }
  
  public function getSegments()
  {
    return $this->segments;
  }
  
  public function setSelectable($selectable)
  {
    $this->selectable = $selectable;
  }
  
  public function getSelectable()
  {
    return $this->selectable;
  }
  
  public function setSelectableWith($selectableWith)
  {
    $this->selectableWith = $selectableWith;
  }
  
  public function getSelectableWith()
  {
    return $this->selectableWith;
  }
  
  public function setSortable($sortable)
  {
    $this->sortable = $sortable;
  }
  
  public function getSortable()
  {
    return $this->sortable;
  }
  
  public function setTypeUrl($typeUrl)
  {
    $this->typeUrl = $typeUrl;
  }
  
  public function getTypeUrl()
  {
    return $this->typeUrl;
  }
}


class_alias(GoogleAdsSearchads360V0ResourcesSearchAds360Field::class, 'Google_Service_SA360_GoogleAdsSearchads360V0ResourcesSearchAds360Field');
