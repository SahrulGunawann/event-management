<?php


namespace Google\Service\Gmail;

class ListFiltersResponse extends \Google\Collection
{
  protected $collection_key = 'filter';
  protected $filterType = Filter::class;
  protected $filterDataType = 'array';

  
  public function setFilter($filter)
  {
    $this->filter = $filter;
  }
  
  public function getFilter()
  {
    return $this->filter;
  }
}


class_alias(ListFiltersResponse::class, 'Google_Service_Gmail_ListFiltersResponse');
