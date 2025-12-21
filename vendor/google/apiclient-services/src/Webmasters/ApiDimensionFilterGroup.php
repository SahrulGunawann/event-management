<?php


namespace Google\Service\Webmasters;

class ApiDimensionFilterGroup extends \Google\Collection
{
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


class_alias(ApiDimensionFilterGroup::class, 'Google_Service_Webmasters_ApiDimensionFilterGroup');
