<?php


namespace Google\Service\MigrationCenterAPI;

class VmwareDiskConfig extends \Google\Model
{
  
  public const BACKING_TYPE_BACKING_TYPE_UNSPECIFIED = 'BACKING_TYPE_UNSPECIFIED';
  
  public const BACKING_TYPE_BACKING_TYPE_FLAT_V1 = 'BACKING_TYPE_FLAT_V1';
  
  public const BACKING_TYPE_BACKING_TYPE_FLAT_V2 = 'BACKING_TYPE_FLAT_V2';
  
  public const BACKING_TYPE_BACKING_TYPE_PMEM = 'BACKING_TYPE_PMEM';
  
  public const BACKING_TYPE_BACKING_TYPE_RDM_V1 = 'BACKING_TYPE_RDM_V1';
  
  public const BACKING_TYPE_BACKING_TYPE_RDM_V2 = 'BACKING_TYPE_RDM_V2';
  
  public const BACKING_TYPE_BACKING_TYPE_SESPARSE = 'BACKING_TYPE_SESPARSE';
  
  public const BACKING_TYPE_BACKING_TYPE_SESPARSE_V1 = 'BACKING_TYPE_SESPARSE_V1';
  
  public const BACKING_TYPE_BACKING_TYPE_SESPARSE_V2 = 'BACKING_TYPE_SESPARSE_V2';
  
  public const RDM_COMPATIBILITY_RDM_COMPATIBILITY_UNSPECIFIED = 'RDM_COMPATIBILITY_UNSPECIFIED';
  
  public const RDM_COMPATIBILITY_PHYSICAL_COMPATIBILITY = 'PHYSICAL_COMPATIBILITY';
  
  public const RDM_COMPATIBILITY_VIRTUAL_COMPATIBILITY = 'VIRTUAL_COMPATIBILITY';
  
  public const VMDK_MODE_VMDK_MODE_UNSPECIFIED = 'VMDK_MODE_UNSPECIFIED';
  
  public const VMDK_MODE_DEPENDENT = 'DEPENDENT';
  
  public const VMDK_MODE_INDEPENDENT_PERSISTENT = 'INDEPENDENT_PERSISTENT';
  
  public const VMDK_MODE_INDEPENDENT_NONPERSISTENT = 'INDEPENDENT_NONPERSISTENT';
  
  public $backingType;
  
  public $rdmCompatibility;
  
  public $shared;
  
  public $vmdkMode;

  
  public function setBackingType($backingType)
  {
    $this->backingType = $backingType;
  }
  
  public function getBackingType()
  {
    return $this->backingType;
  }
  
  public function setRdmCompatibility($rdmCompatibility)
  {
    $this->rdmCompatibility = $rdmCompatibility;
  }
  
  public function getRdmCompatibility()
  {
    return $this->rdmCompatibility;
  }
  
  public function setShared($shared)
  {
    $this->shared = $shared;
  }
  
  public function getShared()
  {
    return $this->shared;
  }
  
  public function setVmdkMode($vmdkMode)
  {
    $this->vmdkMode = $vmdkMode;
  }
  
  public function getVmdkMode()
  {
    return $this->vmdkMode;
  }
}


class_alias(VmwareDiskConfig::class, 'Google_Service_MigrationCenterAPI_VmwareDiskConfig');
