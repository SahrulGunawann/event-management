<?php


namespace Google\Service\CloudIdentity;

class GoogleAppsCloudidentityDevicesV1CertificateTemplate extends \Google\Model
{
  
  public $id;
  
  public $majorVersion;
  
  public $minorVersion;

  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setMajorVersion($majorVersion)
  {
    $this->majorVersion = $majorVersion;
  }
  
  public function getMajorVersion()
  {
    return $this->majorVersion;
  }
  
  public function setMinorVersion($minorVersion)
  {
    $this->minorVersion = $minorVersion;
  }
  
  public function getMinorVersion()
  {
    return $this->minorVersion;
  }
}


class_alias(GoogleAppsCloudidentityDevicesV1CertificateTemplate::class, 'Google_Service_CloudIdentity_GoogleAppsCloudidentityDevicesV1CertificateTemplate');
