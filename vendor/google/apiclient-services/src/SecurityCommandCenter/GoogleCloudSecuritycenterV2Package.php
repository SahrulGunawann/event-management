<?php


namespace Google\Service\SecurityCommandCenter;

class GoogleCloudSecuritycenterV2Package extends \Google\Model
{
  
  public $cpeUri;
  
  public $packageName;
  
  public $packageType;
  
  public $packageVersion;

  
  public function setCpeUri($cpeUri)
  {
    $this->cpeUri = $cpeUri;
  }
  
  public function getCpeUri()
  {
    return $this->cpeUri;
  }
  
  public function setPackageName($packageName)
  {
    $this->packageName = $packageName;
  }
  
  public function getPackageName()
  {
    return $this->packageName;
  }
  
  public function setPackageType($packageType)
  {
    $this->packageType = $packageType;
  }
  
  public function getPackageType()
  {
    return $this->packageType;
  }
  
  public function setPackageVersion($packageVersion)
  {
    $this->packageVersion = $packageVersion;
  }
  
  public function getPackageVersion()
  {
    return $this->packageVersion;
  }
}


class_alias(GoogleCloudSecuritycenterV2Package::class, 'Google_Service_SecurityCommandCenter_GoogleCloudSecuritycenterV2Package');
