<?php


namespace Google\Service\Sheets;

class DuplicateFilterViewRequest extends \Google\Model
{
  
  public $filterId;

  
  public function setFilterId($filterId)
  {
    $this->filterId = $filterId;
  }
  
  public function getFilterId()
  {
    return $this->filterId;
  }
}


class_alias(DuplicateFilterViewRequest::class, 'Google_Service_Sheets_DuplicateFilterViewRequest');
