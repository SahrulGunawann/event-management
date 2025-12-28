<?php


namespace Google\Service\CloudSearch;

class FilterOptions extends \Google\Model
{
  protected $filterType = Filter::class;
  protected $filterDataType = '';
  
  public $objectType;

  
  public function setFilter(Filter $filter)
  {
    $this->filter = $filter;
  }
  
  public function getFilter()
  {
    return $this->filter;
  }
  
  public function setObjectType($objectType)
  {
    $this->objectType = $objectType;
  }
  
  public function getObjectType()
  {
    return $this->objectType;
  }
}


class_alias(FilterOptions::class, 'Google_Service_CloudSearch_FilterOptions');
