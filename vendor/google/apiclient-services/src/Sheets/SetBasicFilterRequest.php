<?php


namespace Google\Service\Sheets;

class SetBasicFilterRequest extends \Google\Model
{
  protected $filterType = BasicFilter::class;
  protected $filterDataType = '';

  
  public function setFilter(BasicFilter $filter)
  {
    $this->filter = $filter;
  }
  
  public function getFilter()
  {
    return $this->filter;
  }
}


class_alias(SetBasicFilterRequest::class, 'Google_Service_Sheets_SetBasicFilterRequest');
