<?php


namespace Google\Service\DatabaseMigrationService;

class SinglePackageChange extends \Google\Model
{
  
  public $packageBody;
  
  public $packageDescription;

  
  public function setPackageBody($packageBody)
  {
    $this->packageBody = $packageBody;
  }
  
  public function getPackageBody()
  {
    return $this->packageBody;
  }
  
  public function setPackageDescription($packageDescription)
  {
    $this->packageDescription = $packageDescription;
  }
  
  public function getPackageDescription()
  {
    return $this->packageDescription;
  }
}


class_alias(SinglePackageChange::class, 'Google_Service_DatabaseMigrationService_SinglePackageChange');
