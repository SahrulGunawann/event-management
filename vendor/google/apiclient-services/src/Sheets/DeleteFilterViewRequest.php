<?php


namespace Google\Service\Sheets;

class DeleteFilterViewRequest extends \Google\Model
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


class_alias(DeleteFilterViewRequest::class, 'Google_Service_Sheets_DeleteFilterViewRequest');
