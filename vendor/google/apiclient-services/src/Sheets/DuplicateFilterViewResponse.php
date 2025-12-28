<?php


namespace Google\Service\Sheets;

class DuplicateFilterViewResponse extends \Google\Model
{
  protected $filterType = FilterView::class;
  protected $filterDataType = '';

  
  public function setFilter(FilterView $filter)
  {
    $this->filter = $filter;
  }
  
  public function getFilter()
  {
    return $this->filter;
  }
}


class_alias(DuplicateFilterViewResponse::class, 'Google_Service_Sheets_DuplicateFilterViewResponse');
