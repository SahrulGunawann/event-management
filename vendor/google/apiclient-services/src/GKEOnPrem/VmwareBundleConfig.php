<?php


namespace Google\Service\GKEOnPrem;

class VmwareBundleConfig extends \Google\Model
{
  protected $statusType = ResourceStatus::class;
  protected $statusDataType = '';
  
  public $version;

  
  public function setStatus(ResourceStatus $status)
  {
    $this->status = $status;
  }
  
  public function getStatus()
  {
    return $this->status;
  }
  
  public function setVersion($version)
  {
    $this->version = $version;
  }
  
  public function getVersion()
  {
    return $this->version;
  }
}


class_alias(VmwareBundleConfig::class, 'Google_Service_GKEOnPrem_VmwareBundleConfig');
