<?php


namespace Google\Service\DatabaseMigrationService;

class ValueListFilter extends \Google\Collection
{
  
  public const VALUE_PRESENT_LIST_VALUE_PRESENT_IN_LIST_UNSPECIFIED = 'VALUE_PRESENT_IN_LIST_UNSPECIFIED';
  
  public const VALUE_PRESENT_LIST_VALUE_PRESENT_IN_LIST_IF_VALUE_LIST = 'VALUE_PRESENT_IN_LIST_IF_VALUE_LIST';
  
  public const VALUE_PRESENT_LIST_VALUE_PRESENT_IN_LIST_IF_VALUE_NOT_LIST = 'VALUE_PRESENT_IN_LIST_IF_VALUE_NOT_LIST';
  protected $collection_key = 'values';
  
  public $ignoreCase;
  
  public $valuePresentList;
  
  public $values;

  
  public function setIgnoreCase($ignoreCase)
  {
    $this->ignoreCase = $ignoreCase;
  }
  
  public function getIgnoreCase()
  {
    return $this->ignoreCase;
  }
  
  public function setValuePresentList($valuePresentList)
  {
    $this->valuePresentList = $valuePresentList;
  }
  
  public function getValuePresentList()
  {
    return $this->valuePresentList;
  }
  
  public function setValues($values)
  {
    $this->values = $values;
  }
  
  public function getValues()
  {
    return $this->values;
  }
}


class_alias(ValueListFilter::class, 'Google_Service_DatabaseMigrationService_ValueListFilter');
