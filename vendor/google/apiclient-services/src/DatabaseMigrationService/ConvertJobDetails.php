<?php


namespace Google\Service\DatabaseMigrationService;

class ConvertJobDetails extends \Google\Model
{
  
  public $filter;

  
  public function setFilter($filter)
  {
    $this->filter = $filter;
  }
  
  public function getFilter()
  {
    return $this->filter;
  }
}


class_alias(ConvertJobDetails::class, 'Google_Service_DatabaseMigrationService_ConvertJobDetails');
