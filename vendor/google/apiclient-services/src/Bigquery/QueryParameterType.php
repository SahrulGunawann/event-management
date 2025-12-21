<?php


namespace Google\Service\Bigquery;

class QueryParameterType extends \Google\Collection
{
  protected $collection_key = 'structTypes';
  protected $arrayTypeType = QueryParameterType::class;
  protected $arrayTypeDataType = '';
  protected $rangeElementTypeType = QueryParameterType::class;
  protected $rangeElementTypeDataType = '';
  protected $structTypesType = QueryParameterTypeStructTypes::class;
  protected $structTypesDataType = 'array';
  
  public $timestampPrecision;
  
  public $type;

  
  public function setArrayType(QueryParameterType $arrayType)
  {
    $this->arrayType = $arrayType;
  }
  
  public function getArrayType()
  {
    return $this->arrayType;
  }
  
  public function setRangeElementType(QueryParameterType $rangeElementType)
  {
    $this->rangeElementType = $rangeElementType;
  }
  
  public function getRangeElementType()
  {
    return $this->rangeElementType;
  }
  
  public function setStructTypes($structTypes)
  {
    $this->structTypes = $structTypes;
  }
  
  public function getStructTypes()
  {
    return $this->structTypes;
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


class_alias(QueryParameterType::class, 'Google_Service_Bigquery_QueryParameterType');
