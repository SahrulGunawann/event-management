<?php


namespace Google\Service\DataCatalog;

class GoogleCloudDatacatalogV1GraphSpecGraphElementTable extends \Google\Collection
{
  
  public const INPUT_SOURCE_INPUT_SOURCE_UNSPECIFIED = 'INPUT_SOURCE_UNSPECIFIED';
  
  public const INPUT_SOURCE_TABLE = 'TABLE';
  
  public const INPUT_SOURCE_VIEW = 'VIEW';
  
  public const KIND_KIND_UNSPECIFIED = 'KIND_UNSPECIFIED';
  
  public const KIND_NODE = 'NODE';
  
  public const KIND_EDGE = 'EDGE';
  protected $collection_key = 'labelAndProperties';
  
  public $alias;
  
  public $dataSource;
  protected $destinationNodeReferenceType = GoogleCloudDatacatalogV1GraphSpecGraphElementTableGraphNodeReference::class;
  protected $destinationNodeReferenceDataType = '';
  
  public $dynamicLabelColumn;
  
  public $dynamicPropertiesColumn;
  
  public $elementKeys;
  
  public $inputSource;
  
  public $kind;
  protected $labelAndPropertiesType = GoogleCloudDatacatalogV1GraphSpecGraphElementTableLabelAndProperties::class;
  protected $labelAndPropertiesDataType = 'array';
  protected $sourceNodeReferenceType = GoogleCloudDatacatalogV1GraphSpecGraphElementTableGraphNodeReference::class;
  protected $sourceNodeReferenceDataType = '';

  
  public function setAlias($alias)
  {
    $this->alias = $alias;
  }
  
  public function getAlias()
  {
    return $this->alias;
  }
  
  public function setDataSource($dataSource)
  {
    $this->dataSource = $dataSource;
  }
  
  public function getDataSource()
  {
    return $this->dataSource;
  }
  
  public function setDestinationNodeReference(GoogleCloudDatacatalogV1GraphSpecGraphElementTableGraphNodeReference $destinationNodeReference)
  {
    $this->destinationNodeReference = $destinationNodeReference;
  }
  
  public function getDestinationNodeReference()
  {
    return $this->destinationNodeReference;
  }
  
  public function setDynamicLabelColumn($dynamicLabelColumn)
  {
    $this->dynamicLabelColumn = $dynamicLabelColumn;
  }
  
  public function getDynamicLabelColumn()
  {
    return $this->dynamicLabelColumn;
  }
  
  public function setDynamicPropertiesColumn($dynamicPropertiesColumn)
  {
    $this->dynamicPropertiesColumn = $dynamicPropertiesColumn;
  }
  
  public function getDynamicPropertiesColumn()
  {
    return $this->dynamicPropertiesColumn;
  }
  
  public function setElementKeys($elementKeys)
  {
    $this->elementKeys = $elementKeys;
  }
  
  public function getElementKeys()
  {
    return $this->elementKeys;
  }
  
  public function setInputSource($inputSource)
  {
    $this->inputSource = $inputSource;
  }
  
  public function getInputSource()
  {
    return $this->inputSource;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setLabelAndProperties($labelAndProperties)
  {
    $this->labelAndProperties = $labelAndProperties;
  }
  
  public function getLabelAndProperties()
  {
    return $this->labelAndProperties;
  }
  
  public function setSourceNodeReference(GoogleCloudDatacatalogV1GraphSpecGraphElementTableGraphNodeReference $sourceNodeReference)
  {
    $this->sourceNodeReference = $sourceNodeReference;
  }
  
  public function getSourceNodeReference()
  {
    return $this->sourceNodeReference;
  }
}


class_alias(GoogleCloudDatacatalogV1GraphSpecGraphElementTable::class, 'Google_Service_DataCatalog_GoogleCloudDatacatalogV1GraphSpecGraphElementTable');
