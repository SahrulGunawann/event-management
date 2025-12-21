<?php


namespace Google\Service\SearchConsole;

class ApiDimensionFilterGroup extends \Google\Collection
{
  public const GROUP_TYPE_AND = 'AND';
  protected $collection_key = 'filters';
  protected $filtersType = ApiDimensionFilter::class;
  protected $filtersDataType = 'array';
  
  public $groupType;

  
  public function setFilters($filters)
  {
    $this->filters = $filters;
  }
  
  public function getFilters()
  {
    return $this->filters;
  }
  
  public function setGroupType($groupType)
  {
    $this->groupType = $groupType;
  }
  
  public function getGroupType()
  {
    return $this->groupType;
  }
}


class_alias(ApiDimensionFilterGroup::class, 'Google_Service_SearchConsole_ApiDimensionFilterGroup');
