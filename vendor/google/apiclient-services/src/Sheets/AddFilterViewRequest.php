<?php


namespace Google\Service\Sheets;

class AddFilterViewRequest extends \Google\Model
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


class_alias(AddFilterViewRequest::class, 'Google_Service_Sheets_AddFilterViewRequest');
