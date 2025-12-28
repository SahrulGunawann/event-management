<?php


namespace Google\Service\ContainerAnalysis;

class LicensesSummary extends \Google\Model
{
  
  public $count;
  
  public $license;

  
  public function setCount($count)
  {
    $this->count = $count;
  }
  
  public function getCount()
  {
    return $this->count;
  }
  
  public function setLicense($license)
  {
    $this->license = $license;
  }
  
  public function getLicense()
  {
    return $this->license;
  }
}


class_alias(LicensesSummary::class, 'Google_Service_ContainerAnalysis_LicensesSummary');
