<?php


namespace Google\Service\SQLAdmin;

class Flag extends \Google\Collection
{
  
  public const FLAG_SCOPE_SQL_FLAG_SCOPE_UNSPECIFIED = 'SQL_FLAG_SCOPE_UNSPECIFIED';
  
  public const FLAG_SCOPE_SQL_FLAG_SCOPE_DATABASE = 'SQL_FLAG_SCOPE_DATABASE';
  
  public const FLAG_SCOPE_SQL_FLAG_SCOPE_CONNECTION_POOL = 'SQL_FLAG_SCOPE_CONNECTION_POOL';
  
  public const TYPE_SQL_FLAG_TYPE_UNSPECIFIED = 'SQL_FLAG_TYPE_UNSPECIFIED';
  
  public const TYPE_BOOLEAN = 'BOOLEAN';
  
  public const TYPE_STRING = 'STRING';
  
  public const TYPE_INTEGER = 'INTEGER';
  
  public const TYPE_NONE = 'NONE';
  
  public const TYPE_MYSQL_TIMEZONE_OFFSET = 'MYSQL_TIMEZONE_OFFSET';
  
  public const TYPE_FLOAT = 'FLOAT';
  
  public const TYPE_REPEATED_STRING = 'REPEATED_STRING';
  protected $collection_key = 'appliesTo';
  
  public $allowedIntValues;
  
  public $allowedStringValues;
  
  public $appliesTo;
  
  public $flagScope;
  
  public $inBeta;
  
  public $kind;
  
  public $maxValue;
  
  public $minValue;
  
  public $name;
  
  public $recommendedIntValue;
  
  public $recommendedStringValue;
  
  public $requiresRestart;
  
  public $type;

  
  public function setAllowedIntValues($allowedIntValues)
  {
    $this->allowedIntValues = $allowedIntValues;
  }
  
  public function getAllowedIntValues()
  {
    return $this->allowedIntValues;
  }
  
  public function setAllowedStringValues($allowedStringValues)
  {
    $this->allowedStringValues = $allowedStringValues;
  }
  
  public function getAllowedStringValues()
  {
    return $this->allowedStringValues;
  }
  
  public function setAppliesTo($appliesTo)
  {
    $this->appliesTo = $appliesTo;
  }
  
  public function getAppliesTo()
  {
    return $this->appliesTo;
  }
  
  public function setFlagScope($flagScope)
  {
    $this->flagScope = $flagScope;
  }
  
  public function getFlagScope()
  {
    return $this->flagScope;
  }
  
  public function setInBeta($inBeta)
  {
    $this->inBeta = $inBeta;
  }
  
  public function getInBeta()
  {
    return $this->inBeta;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setMaxValue($maxValue)
  {
    $this->maxValue = $maxValue;
  }
  
  public function getMaxValue()
  {
    return $this->maxValue;
  }
  
  public function setMinValue($minValue)
  {
    $this->minValue = $minValue;
  }
  
  public function getMinValue()
  {
    return $this->minValue;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setRecommendedIntValue($recommendedIntValue)
  {
    $this->recommendedIntValue = $recommendedIntValue;
  }
  
  public function getRecommendedIntValue()
  {
    return $this->recommendedIntValue;
  }
  
  public function setRecommendedStringValue($recommendedStringValue)
  {
    $this->recommendedStringValue = $recommendedStringValue;
  }
  
  public function getRecommendedStringValue()
  {
    return $this->recommendedStringValue;
  }
  
  public function setRequiresRestart($requiresRestart)
  {
    $this->requiresRestart = $requiresRestart;
  }
  
  public function getRequiresRestart()
  {
    return $this->requiresRestart;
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


class_alias(Flag::class, 'Google_Service_SQLAdmin_Flag');
