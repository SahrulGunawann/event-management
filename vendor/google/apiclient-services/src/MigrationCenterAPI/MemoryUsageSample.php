<?php


namespace Google\Service\MigrationCenterAPI;

class MemoryUsageSample extends \Google\Model
{
  
  public $utilizedPercentage;

  
  public function setUtilizedPercentage($utilizedPercentage)
  {
    $this->utilizedPercentage = $utilizedPercentage;
  }
  
  public function getUtilizedPercentage()
  {
    return $this->utilizedPercentage;
  }
}


class_alias(MemoryUsageSample::class, 'Google_Service_MigrationCenterAPI_MemoryUsageSample');
