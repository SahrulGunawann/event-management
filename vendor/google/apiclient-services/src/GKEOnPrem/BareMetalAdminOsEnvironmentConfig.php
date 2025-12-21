<?php


namespace Google\Service\GKEOnPrem;

class BareMetalAdminOsEnvironmentConfig extends \Google\Model
{
  
  public $packageRepoExcluded;

  
  public function setPackageRepoExcluded($packageRepoExcluded)
  {
    $this->packageRepoExcluded = $packageRepoExcluded;
  }
  
  public function getPackageRepoExcluded()
  {
    return $this->packageRepoExcluded;
  }
}


class_alias(BareMetalAdminOsEnvironmentConfig::class, 'Google_Service_GKEOnPrem_BareMetalAdminOsEnvironmentConfig');
