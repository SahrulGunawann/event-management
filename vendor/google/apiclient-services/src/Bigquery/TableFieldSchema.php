<?php


namespace Google\Service\Bigquery;

class TableFieldSchema extends \Google\Collection
{
  
  public const ROUNDING_MODE_ROUNDING_MODE_UNSPECIFIED = 'ROUNDING_MODE_UNSPECIFIED';
  
  public const ROUNDING_MODE_ROUND_HALF_AWAY_FROM_ZERO = 'ROUND_HALF_AWAY_FROM_ZERO';
  
  public const ROUNDING_MODE_ROUND_HALF_EVEN = 'ROUND_HALF_EVEN';
  protected $collection_key = 'fields';
  protected $categoriesType = TableFieldSchemaCategories::class;
  protected $categoriesDataType = '';
  
  public $collation;
  protected $dataPoliciesType = DataPolicyOption::class;
  protected $dataPoliciesDataType = 'array';
  
  public $defaultValueExpression;
  
  public $description;
  protected $fieldsType = TableFieldSchema::class;
  protected $fieldsDataType = 'array';
  
  public $foreignTypeDefinition;
  
  public $maxLength;
  
  public $mode;
  
  public $name;
  protected $policyTagsType = TableFieldSchemaPolicyTags::class;
  protected $policyTagsDataType = '';
  
  public $precision;
  protected $rangeElementTypeType = TableFieldSchemaRangeElementType::class;
  protected $rangeElementTypeDataType = '';
  
  public $roundingMode;
  
  public $scale;
  
  public $timestampPrecision;
  
  public $type;

  
  public function setCategories(TableFieldSchemaCategories $categories)
  {
    $this->categories = $categories;
  }
  
  public function getCategories()
  {
    return $this->categories;
  }
  
  public function setCollation($collation)
  {
    $this->collation = $collation;
  }
  
  public function getCollation()
  {
    return $this->collation;
  }
  
  public function setDataPolicies($dataPolicies)
  {
    $this->dataPolicies = $dataPolicies;
  }
  
  public function getDataPolicies()
  {
    return $this->dataPolicies;
  }
  
  public function setDefaultValueExpression($defaultValueExpression)
  {
    $this->defaultValueExpression = $defaultValueExpression;
  }
  
  public function getDefaultValueExpression()
  {
    return $this->defaultValueExpression;
  }
  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setFields($fields)
  {
    $this->fields = $fields;
  }
  
  public function getFields()
  {
    return $this->fields;
  }
  
  public function setForeignTypeDefinition($foreignTypeDefinition)
  {
    $this->foreignTypeDefinition = $foreignTypeDefinition;
  }
  
  public function getForeignTypeDefinition()
  {
    return $this->foreignTypeDefinition;
  }
  
  public function setMaxLength($maxLength)
  {
    $this->maxLength = $maxLength;
  }
  
  public function getMaxLength()
  {
    return $this->maxLength;
  }
  
  public function setMode($mode)
  {
    $this->mode = $mode;
  }
  
  public function getMode()
  {
    return $this->mode;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setPolicyTags(TableFieldSchemaPolicyTags $policyTags)
  {
    $this->policyTags = $policyTags;
  }
  
  public function getPolicyTags()
  {
    return $this->policyTags;
  }
  
  public function setPrecision($precision)
  {
    $this->precision = $precision;
  }
  
  public function getPrecision()
  {
    return $this->precision;
  }
  
  public function setRangeElementType(TableFieldSchemaRangeElementType $rangeElementType)
  {
    $this->rangeElementType = $rangeElementType;
  }
  
  public function getRangeElementType()
  {
    return $this->rangeElementType;
  }
  
  public function setRoundingMode($roundingMode)
  {
    $this->roundingMode = $roundingMode;
  }
  
  public function getRoundingMode()
  {
    return $this->roundingMode;
  }
  
  public function setScale($scale)
  {
    $this->scale = $scale;
  }
  
  public function getScale()
  {
    return $this->scale;
  }
  
  public function setTimestampPrecision($timestampPrecision)
  {
    $this->timestampPrecision = $timestampPrecision;
  }
  
  public function getTimestampPrecision()
  {
    return $this->timestampPrecision;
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


class_alias(TableFieldSchema::class, 'Google_Service_Bigquery_TableFieldSchema');
