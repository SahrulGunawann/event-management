<?php


namespace Google\Service\GKEOnPrem;

class BareMetalOsEnvironmentConfig extends \Google\Model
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


class_alias(BareMetalOsEnvironmentConfig::class, 'Google_Service_GKEOnPrem_BareMetalOsEnvironmentConfig');
