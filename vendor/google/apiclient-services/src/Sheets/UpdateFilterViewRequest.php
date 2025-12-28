<?php


namespace Google\Service\Sheets;

class UpdateFilterViewRequest extends \Google\Model
{
  
  public $fields;
  protected $filterType = FilterView::class;
  protected $filterDataType = '';

  
  public function setFields($fields)
  {
    $this->fields = $fields;
  }
  
  public function getFields()
  {
    return $this->fields;
  }
  
  public function setFilter(FilterView $filter)
  {
    $this->filter = $filter;
  }
  
  public function getFilter()
  {
    return $this->filter;
  }
}


class_alias(UpdateFilterViewRequest::class, 'Google_Service_Sheets_UpdateFilterViewRequest');
