<?php


namespace Google\Service\CloudAlloyDBAdmin;

class SupportedDatabaseFlag extends \Google\Collection
{
  
  public const SCOPE_SCOPE_UNSPECIFIED = 'SCOPE_UNSPECIFIED';
  
  public const SCOPE_DATABASE = 'DATABASE';
  
  public const SCOPE_CONNECTION_POOL = 'CONNECTION_POOL';
  
  public const VALUE_TYPE_VALUE_TYPE_UNSPECIFIED = 'VALUE_TYPE_UNSPECIFIED';
  
  public const VALUE_TYPE_STRING = 'STRING';
  
  public const VALUE_TYPE_INTEGER = 'INTEGER';
  
  public const VALUE_TYPE_FLOAT = 'FLOAT';
  
  public const VALUE_TYPE_NONE = 'NONE';
  protected $collection_key = 'supportedDbVersions';
  
  public $acceptsMultipleValues;
  
  public $flagName;
  protected $integerRestrictionsType = IntegerRestrictions::class;
  protected $integerRestrictionsDataType = '';
  
  public $name;
  
  public $recommendedIntegerValue;
  
  public $recommendedStringValue;
  
  public $requiresDbRestart;
  
  public $scope;
  protected $stringRestrictionsType = StringRestrictions::class;
  protected $stringRestrictionsDataType = '';
  
  public $supportedDbVersions;
  
  public $valueType;

  
  public function setAcceptsMultipleValues($acceptsMultipleValues)
  {
    $this->acceptsMultipleValues = $acceptsMultipleValues;
  }
  
  public function getAcceptsMultipleValues()
  {
    return $this->acceptsMultipleValues;
  }
  
  public function setFlagName($flagName)
  {
    $this->flagName = $flagName;
  }
  
  public function getFlagName()
  {
    return $this->flagName;
  }
  
  public function setIntegerRestrictions(IntegerRestrictions $integerRestrictions)
  {
    $this->integerRestrictions = $integerRestrictions;
  }
  
  public function getIntegerRestrictions()
  {
    return $this->integerRestrictions;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setRecommendedIntegerValue($recommendedIntegerValue)
  {
    $this->recommendedIntegerValue = $recommendedIntegerValue;
  }
  
  public function getRecommendedIntegerValue()
  {
    return $this->recommendedIntegerValue;
  }
  
  public function setRecommendedStringValue($recommendedStringValue)
  {
    $this->recommendedStringValue = $recommendedStringValue;
  }
  
  public function getRecommendedStringValue()
  {
    return $this->recommendedStringValue;
  }
  
  public function setRequiresDbRestart($requiresDbRestart)
  {
    $this->requiresDbRestart = $requiresDbRestart;
  }
  
  public function getRequiresDbRestart()
  {
    return $this->requiresDbRestart;
  }
  
  public function setScope($scope)
  {
    $this->scope = $scope;
  }
  
  public function getScope()
  {
    return $this->scope;
  }
  
  public function setStringRestrictions(StringRestrictions $stringRestrictions)
  {
    $this->stringRestrictions = $stringRestrictions;
  }
  
  public function getStringRestrictions()
  {
    return $this->stringRestrictions;
  }
  
  public function setSupportedDbVersions($supportedDbVersions)
  {
    $this->supportedDbVersions = $supportedDbVersions;
  }
  
  public function getSupportedDbVersions()
  {
    return $this->supportedDbVersions;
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


class_alias(SupportedDatabaseFlag::class, 'Google_Service_CloudAlloyDBAdmin_SupportedDatabaseFlag');
