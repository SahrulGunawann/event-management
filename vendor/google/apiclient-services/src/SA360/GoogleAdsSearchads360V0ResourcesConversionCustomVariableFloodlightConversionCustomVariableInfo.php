<?php


namespace Google\Service\SA360;

class GoogleAdsSearchads360V0ResourcesConversionCustomVariableFloodlightConversionCustomVariableInfo extends \Google\Model
{
  
  public const FLOODLIGHT_VARIABLE_DATA_TYPE_UNSPECIFIED = 'UNSPECIFIED';
  
  public const FLOODLIGHT_VARIABLE_DATA_TYPE_UNKNOWN = 'UNKNOWN';
  
  public const FLOODLIGHT_VARIABLE_DATA_TYPE_NUMBER = 'NUMBER';
  
  public const FLOODLIGHT_VARIABLE_DATA_TYPE_STRING = 'STRING';
  
  public const FLOODLIGHT_VARIABLE_TYPE_UNSPECIFIED = 'UNSPECIFIED';
  
  public const FLOODLIGHT_VARIABLE_TYPE_UNKNOWN = 'UNKNOWN';
  
  public const FLOODLIGHT_VARIABLE_TYPE_DIMENSION = 'DIMENSION';
  
  public const FLOODLIGHT_VARIABLE_TYPE_METRIC = 'METRIC';
  
  public const FLOODLIGHT_VARIABLE_TYPE_UNSET = 'UNSET';
  
  public $floodlightVariableDataType;
  
  public $floodlightVariableType;

  
  public function setFloodlightVariableDataType($floodlightVariableDataType)
  {
    $this->floodlightVariableDataType = $floodlightVariableDataType;
  }
  
  public function getFloodlightVariableDataType()
  {
    return $this->floodlightVariableDataType;
  }
  
  public function setFloodlightVariableType($floodlightVariableType)
  {
    $this->floodlightVariableType = $floodlightVariableType;
  }
  
  public function getFloodlightVariableType()
  {
    return $this->floodlightVariableType;
  }
}


class_alias(GoogleAdsSearchads360V0ResourcesConversionCustomVariableFloodlightConversionCustomVariableInfo::class, 'Google_Service_SA360_GoogleAdsSearchads360V0ResourcesConversionCustomVariableFloodlightConversionCustomVariableInfo');
