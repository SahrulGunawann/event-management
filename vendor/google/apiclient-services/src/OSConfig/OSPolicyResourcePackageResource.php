<?php


namespace Google\Service\OSConfig;

class OSPolicyResourcePackageResource extends \Google\Model
{
  
  public const DESIRED_STATE_DESIRED_STATE_UNSPECIFIED = 'DESIRED_STATE_UNSPECIFIED';
  
  public const DESIRED_STATE_INSTALLED = 'INSTALLED';
  
  public const DESIRED_STATE_REMOVED = 'REMOVED';
  protected $aptType = OSPolicyResourcePackageResourceAPT::class;
  protected $aptDataType = '';
  protected $debType = OSPolicyResourcePackageResourceDeb::class;
  protected $debDataType = '';
  
  public $desiredState;
  protected $googetType = OSPolicyResourcePackageResourceGooGet::class;
  protected $googetDataType = '';
  protected $msiType = OSPolicyResourcePackageResourceMSI::class;
  protected $msiDataType = '';
  protected $rpmType = OSPolicyResourcePackageResourceRPM::class;
  protected $rpmDataType = '';
  protected $yumType = OSPolicyResourcePackageResourceYUM::class;
  protected $yumDataType = '';
  protected $zypperType = OSPolicyResourcePackageResourceZypper::class;
  protected $zypperDataType = '';

  
  public function setApt(OSPolicyResourcePackageResourceAPT $apt)
  {
    $this->apt = $apt;
  }
  
  public function getApt()
  {
    return $this->apt;
  }
  
  public function setDeb(OSPolicyResourcePackageResourceDeb $deb)
  {
    $this->deb = $deb;
  }
  
  public function getDeb()
  {
    return $this->deb;
  }
  
  public function setDesiredState($desiredState)
  {
    $this->desiredState = $desiredState;
  }
  
  public function getDesiredState()
  {
    return $this->desiredState;
  }
  
  public function setGooget(OSPolicyResourcePackageResourceGooGet $googet)
  {
    $this->googet = $googet;
  }
  
  public function getGooget()
  {
    return $this->googet;
  }
  
  public function setMsi(OSPolicyResourcePackageResourceMSI $msi)
  {
    $this->msi = $msi;
  }
  
  public function getMsi()
  {
    return $this->msi;
  }
  
  public function setRpm(OSPolicyResourcePackageResourceRPM $rpm)
  {
    $this->rpm = $rpm;
  }
  
  public function getRpm()
  {
    return $this->rpm;
  }
  
  public function setYum(OSPolicyResourcePackageResourceYUM $yum)
  {
    $this->yum = $yum;
  }
  
  public function getYum()
  {
    return $this->yum;
  }
  
  public function setZypper(OSPolicyResourcePackageResourceZypper $zypper)
  {
    $this->zypper = $zypper;
  }
  
  public function getZypper()
  {
    return $this->zypper;
  }
}


class_alias(OSPolicyResourcePackageResource::class, 'Google_Service_OSConfig_OSPolicyResourcePackageResource');
