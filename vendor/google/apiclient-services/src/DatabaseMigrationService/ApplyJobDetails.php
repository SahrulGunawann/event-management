<?php


namespace Google\Service\DatabaseMigrationService;

class ApplyJobDetails extends \Google\Model
{
  
  public $connectionProfile;
  
  public $filter;

  
  public function setConnectionProfile($connectionProfile)
  {
    $this->connectionProfile = $connectionProfile;
  }
  
  public function getConnectionProfile()
  {
    return $this->connectionProfile;
  }
  
  public function setFilter($filter)
  {
    $this->filter = $filter;
  }
  
  public function getFilter()
  {
    return $this->filter;
  }
}


class_alias(ApplyJobDetails::class, 'Google_Service_DatabaseMigrationService_ApplyJobDetails');
