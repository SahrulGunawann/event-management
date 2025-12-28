<?php


namespace Google\Service\CloudSearch;

class QueryOperator extends \Google\Collection
{
  
  public const TYPE_UNKNOWN = 'UNKNOWN';
  public const TYPE_INTEGER = 'INTEGER';
  public const TYPE_DOUBLE = 'DOUBLE';
  public const TYPE_TIMESTAMP = 'TIMESTAMP';
  public const TYPE_BOOLEAN = 'BOOLEAN';
  public const TYPE_ENUM = 'ENUM';
  public const TYPE_DATE = 'DATE';
  public const TYPE_TEXT = 'TEXT';
  public const TYPE_HTML = 'HTML';
  protected $collection_key = 'enumValues';
  
  public $displayName;
  
  public $enumValues;
  
  public $greaterThanOperatorName;
  
  public $isFacetable;
  
  public $isRepeatable;
  
  public $isReturnable;
  
  public $isSortable;
  
  public $isSuggestable;
  
  public $lessThanOperatorName;
  
  public $objectType;
  
  public $operatorName;
  
  public $type;

  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setEnumValues($enumValues)
  {
    $this->enumValues = $enumValues;
  }
  
  public function getEnumValues()
  {
    return $this->enumValues;
  }
  
  public function setGreaterThanOperatorName($greaterThanOperatorName)
  {
    $this->greaterThanOperatorName = $greaterThanOperatorName;
  }
  
  public function getGreaterThanOperatorName()
  {
    return $this->greaterThanOperatorName;
  }
  
  public function setIsFacetable($isFacetable)
  {
    $this->isFacetable = $isFacetable;
  }
  
  public function getIsFacetable()
  {
    return $this->isFacetable;
  }
  
  public function setIsRepeatable($isRepeatable)
  {
    $this->isRepeatable = $isRepeatable;
  }
  
  public function getIsRepeatable()
  {
    return $this->isRepeatable;
  }
  
  public function setIsReturnable($isReturnable)
  {
    $this->isReturnable = $isReturnable;
  }
  
  public function getIsReturnable()
  {
    return $this->isReturnable;
  }
  
  public function setIsSortable($isSortable)
  {
    $this->isSortable = $isSortable;
  }
  
  public function getIsSortable()
  {
    return $this->isSortable;
  }
  
  public function setIsSuggestable($isSuggestable)
  {
    $this->isSuggestable = $isSuggestable;
  }
  
  public function getIsSuggestable()
  {
    return $this->isSuggestable;
  }
  
  public function setLessThanOperatorName($lessThanOperatorName)
  {
    $this->lessThanOperatorName = $lessThanOperatorName;
  }
  
  public function getLessThanOperatorName()
  {
    return $this->lessThanOperatorName;
  }
  
  public function setObjectType($objectType)
  {
    $this->objectType = $objectType;
  }
  
  public function getObjectType()
  {
    return $this->objectType;
  }
  
  public function setOperatorName($operatorName)
  {
    $this->operatorName = $operatorName;
  }
  
  public function getOperatorName()
  {
    return $this->operatorName;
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


class_alias(QueryOperator::class, 'Google_Service_CloudSearch_QueryOperator');
