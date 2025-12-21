<?php


namespace Google\Service\SA360;

class GoogleAdsSearchads360V0ResourcesCustomColumn extends \Google\Collection
{
  
  public const RENDER_TYPE_UNSPECIFIED = 'UNSPECIFIED';
  
  public const RENDER_TYPE_UNKNOWN = 'UNKNOWN';
  
  public const RENDER_TYPE_NUMBER = 'NUMBER';
  
  public const RENDER_TYPE_PERCENT = 'PERCENT';
  
  public const RENDER_TYPE_MONEY = 'MONEY';
  
  public const RENDER_TYPE_STRING = 'STRING';
  
  public const RENDER_TYPE_BOOLEAN = 'BOOLEAN';
  
  public const RENDER_TYPE_DATE = 'DATE';
  
  public const VALUE_TYPE_UNSPECIFIED = 'UNSPECIFIED';
  
  public const VALUE_TYPE_UNKNOWN = 'UNKNOWN';
  
  public const VALUE_TYPE_STRING = 'STRING';
  
  public const VALUE_TYPE_INT64 = 'INT64';
  
  public const VALUE_TYPE_DOUBLE = 'DOUBLE';
  
  public const VALUE_TYPE_BOOLEAN = 'BOOLEAN';
  
  public const VALUE_TYPE_DATE = 'DATE';
  protected $collection_key = 'referencedSystemColumns';
  
  public $description;
  
  public $id;
  
  public $name;
  
  public $queryable;
  
  public $referencedSystemColumns;
  
  public $referencesAttributes;
  
  public $referencesMetrics;
  
  public $renderType;
  
  public $resourceName;
  
  public $valueType;

  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setQueryable($queryable)
  {
    $this->queryable = $queryable;
  }
  
  public function getQueryable()
  {
    return $this->queryable;
  }
  
  public function setReferencedSystemColumns($referencedSystemColumns)
  {
    $this->referencedSystemColumns = $referencedSystemColumns;
  }
  
  public function getReferencedSystemColumns()
  {
    return $this->referencedSystemColumns;
  }
  
  public function setReferencesAttributes($referencesAttributes)
  {
    $this->referencesAttributes = $referencesAttributes;
  }
  
  public function getReferencesAttributes()
  {
    return $this->referencesAttributes;
  }
  
  public function setReferencesMetrics($referencesMetrics)
  {
    $this->referencesMetrics = $referencesMetrics;
  }
  
  public function getReferencesMetrics()
  {
    return $this->referencesMetrics;
  }
  
  public function setRenderType($renderType)
  {
    $this->renderType = $renderType;
  }
  
  public function getRenderType()
  {
    return $this->renderType;
  }
  
  public function setResourceName($resourceName)
  {
    $this->resourceName = $resourceName;
  }
  
  public function getResourceName()
  {
    return $this->resourceName;
  }
  
  public function setValueType($valueType)
  {
    $this->valueType = $valueType;
  }
  
  public function getValueType()
  {
    return $this->valueType;
  }
}


class_alias(GoogleAdsSearchads360V0ResourcesCustomColumn::class, 'Google_Service_SA360_GoogleAdsSearchads360V0ResourcesCustomColumn');
