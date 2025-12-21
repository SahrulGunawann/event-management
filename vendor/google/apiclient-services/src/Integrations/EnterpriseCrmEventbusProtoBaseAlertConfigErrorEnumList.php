<?php


namespace Google\Service\Integrations;

class EnterpriseCrmEventbusProtoBaseAlertConfigErrorEnumList extends \Google\Collection
{
  public const FILTER_TYPE_DEFAULT_INCLUSIVE = 'DEFAULT_INCLUSIVE';
  public const FILTER_TYPE_EXCLUSIVE = 'EXCLUSIVE';
  protected $collection_key = 'enumStrings';
  
  public $enumStrings;
  
  public $filterType;

  
  public function setEnumStrings($enumStrings)
  {
    $this->enumStrings = $enumStrings;
  }
  
  public function getEnumStrings()
  {
    return $this->enumStrings;
  }
  
  public function setFilterType($filterType)
  {
    $this->filterType = $filterType;
  }
  
  public function getFilterType()
  {
    return $this->filterType;
  }
}


class_alias(EnterpriseCrmEventbusProtoBaseAlertConfigErrorEnumList::class, 'Google_Service_Integrations_EnterpriseCrmEventbusProtoBaseAlertConfigErrorEnumList');
