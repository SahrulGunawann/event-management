<?php


namespace Google\Service\CloudNaturalLanguage;

class XPSDataType extends \Google\Collection
{
  
  public const TYPE_CODE_TYPE_CODE_UNSPECIFIED = 'TYPE_CODE_UNSPECIFIED';
  
  public const TYPE_CODE_FLOAT64 = 'FLOAT64';
  
  public const TYPE_CODE_TIMESTAMP = 'TIMESTAMP';
  
  public const TYPE_CODE_STRING = 'STRING';
  
  public const TYPE_CODE_ARRAY = 'ARRAY';
  
  public const TYPE_CODE_STRUCT = 'STRUCT';
  
  public const TYPE_CODE_CATEGORY = 'CATEGORY';
  protected $collection_key = 'compatibleDataTypes';
  protected $compatibleDataTypesType = XPSDataType::class;
  protected $compatibleDataTypesDataType = 'array';
  protected $listElementTypeType = XPSDataType::class;
  protected $listElementTypeDataType = '';
  
  public $nullable;
  protected $structTypeType = XPSStructType::class;
  protected $structTypeDataType = '';
  
  public $timeFormat;
  
  public $typeCode;

  
  public function setCompatibleDataTypes($compatibleDataTypes)
  {
    $this->compatibleDataTypes = $compatibleDataTypes;
  }
  
  public function getCompatibleDataTypes()
  {
    return $this->compatibleDataTypes;
  }
  
  public function setListElementType(XPSDataType $listElementType)
  {
    $this->listElementType = $listElementType;
  }
  
  public function getListElementType()
  {
    return $this->listElementType;
  }
  
  public function setNullable($nullable)
  {
    $this->nullable = $nullable;
  }
  
  public function getNullable()
  {
    return $this->nullable;
  }
  
  public function setStructType(XPSStructType $structType)
  {
    $this->structType = $structType;
  }
  
  public function getStructType()
  {
    return $this->structType;
  }
  
  public function setTimeFormat($timeFormat)
  {
    $this->timeFormat = $timeFormat;
  }
  
  public function getTimeFormat()
  {
    return $this->timeFormat;
  }
  
  public function setTypeCode($typeCode)
  {
    $this->typeCode = $typeCode;
  }
  
  public function getTypeCode()
  {
    return $this->typeCode;
  }
}


class_alias(XPSDataType::class, 'Google_Service_CloudNaturalLanguage_XPSDataType');
