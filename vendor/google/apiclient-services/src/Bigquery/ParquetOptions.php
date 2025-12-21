<?php


namespace Google\Service\Bigquery;

class ParquetOptions extends \Google\Model
{
  
  public const MAP_TARGET_TYPE_MAP_TARGET_TYPE_UNSPECIFIED = 'MAP_TARGET_TYPE_UNSPECIFIED';
  
  public const MAP_TARGET_TYPE_ARRAY_OF_STRUCT = 'ARRAY_OF_STRUCT';
  
  public $enableListInference;
  
  public $enumAsString;
  
  public $mapTargetType;

  
  public function setEnableListInference($enableListInference)
  {
    $this->enableListInference = $enableListInference;
  }
  
  public function getEnableListInference()
  {
    return $this->enableListInference;
  }
  
  public function setEnumAsString($enumAsString)
  {
    $this->enumAsString = $enumAsString;
  }
  
  public function getEnumAsString()
  {
    return $this->enumAsString;
  }
  
  public function setMapTargetType($mapTargetType)
  {
    $this->mapTargetType = $mapTargetType;
  }
  
  public function getMapTargetType()
  {
    return $this->mapTargetType;
  }
}


class_alias(ParquetOptions::class, 'Google_Service_Bigquery_ParquetOptions');
