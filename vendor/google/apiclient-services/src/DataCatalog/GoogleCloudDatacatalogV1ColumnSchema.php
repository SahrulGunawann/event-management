<?php


namespace Google\Service\DataCatalog;

class GoogleCloudDatacatalogV1ColumnSchema extends \Google\Collection
{
  
  public const HIGHEST_INDEXING_TYPE_INDEXING_TYPE_UNSPECIFIED = 'INDEXING_TYPE_UNSPECIFIED';
  
  public const HIGHEST_INDEXING_TYPE_INDEXING_TYPE_NONE = 'INDEXING_TYPE_NONE';
  
  public const HIGHEST_INDEXING_TYPE_INDEXING_TYPE_NON_UNIQUE = 'INDEXING_TYPE_NON_UNIQUE';
  
  public const HIGHEST_INDEXING_TYPE_INDEXING_TYPE_UNIQUE = 'INDEXING_TYPE_UNIQUE';
  
  public const HIGHEST_INDEXING_TYPE_INDEXING_TYPE_PRIMARY_KEY = 'INDEXING_TYPE_PRIMARY_KEY';
  protected $collection_key = 'subcolumns';
  
  public $column;
  
  public $defaultValue;
  
  public $description;
  
  public $gcRule;
  
  public $highestIndexingType;
  protected $lookerColumnSpecType = GoogleCloudDatacatalogV1ColumnSchemaLookerColumnSpec::class;
  protected $lookerColumnSpecDataType = '';
  
  public $mode;
  
  public $ordinalPosition;
  protected $rangeElementTypeType = GoogleCloudDatacatalogV1ColumnSchemaFieldElementType::class;
  protected $rangeElementTypeDataType = '';
  protected $subcolumnsType = GoogleCloudDatacatalogV1ColumnSchema::class;
  protected $subcolumnsDataType = 'array';
  
  public $type;

  
  public function setColumn($column)
  {
    $this->column = $column;
  }
  
  public function getColumn()
  {
    return $this->column;
  }
  
  public function setDefaultValue($defaultValue)
  {
    $this->defaultValue = $defaultValue;
  }
  
  public function getDefaultValue()
  {
    return $this->defaultValue;
  }
  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setGcRule($gcRule)
  {
    $this->gcRule = $gcRule;
  }
  
  public function getGcRule()
  {
    return $this->gcRule;
  }
  
  public function setHighestIndexingType($highestIndexingType)
  {
    $this->highestIndexingType = $highestIndexingType;
  }
  
  public function getHighestIndexingType()
  {
    return $this->highestIndexingType;
  }
  
  public function setLookerColumnSpec(GoogleCloudDatacatalogV1ColumnSchemaLookerColumnSpec $lookerColumnSpec)
  {
    $this->lookerColumnSpec = $lookerColumnSpec;
  }
  
  public function getLookerColumnSpec()
  {
    return $this->lookerColumnSpec;
  }
  
  public function setMode($mode)
  {
    $this->mode = $mode;
  }
  
  public function getMode()
  {
    return $this->mode;
  }
  
  public function setOrdinalPosition($ordinalPosition)
  {
    $this->ordinalPosition = $ordinalPosition;
  }
  
  public function getOrdinalPosition()
  {
    return $this->ordinalPosition;
  }
  
  public function setRangeElementType(GoogleCloudDatacatalogV1ColumnSchemaFieldElementType $rangeElementType)
  {
    $this->rangeElementType = $rangeElementType;
  }
  
  public function getRangeElementType()
  {
    return $this->rangeElementType;
  }
  
  public function setSubcolumns($subcolumns)
  {
    $this->subcolumns = $subcolumns;
  }
  
  public function getSubcolumns()
  {
    return $this->subcolumns;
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


class_alias(GoogleCloudDatacatalogV1ColumnSchema::class, 'Google_Service_DataCatalog_GoogleCloudDatacatalogV1ColumnSchema');
