<?php


namespace Google\Service\Backupdr;

class RestoreBackupRequest extends \Google\Model
{
  
  public $clearOverridesFieldMask;
  protected $computeInstanceRestorePropertiesType = ComputeInstanceRestoreProperties::class;
  protected $computeInstanceRestorePropertiesDataType = '';
  protected $computeInstanceTargetEnvironmentType = ComputeInstanceTargetEnvironment::class;
  protected $computeInstanceTargetEnvironmentDataType = '';
  protected $diskRestorePropertiesType = DiskRestoreProperties::class;
  protected $diskRestorePropertiesDataType = '';
  protected $diskTargetEnvironmentType = DiskTargetEnvironment::class;
  protected $diskTargetEnvironmentDataType = '';
  protected $regionDiskTargetEnvironmentType = RegionDiskTargetEnvironment::class;
  protected $regionDiskTargetEnvironmentDataType = '';
  
  public $requestId;

  
  public function setClearOverridesFieldMask($clearOverridesFieldMask)
  {
    $this->clearOverridesFieldMask = $clearOverridesFieldMask;
  }
  
  public function getClearOverridesFieldMask()
  {
    return $this->clearOverridesFieldMask;
  }
  
  public function setComputeInstanceRestoreProperties(ComputeInstanceRestoreProperties $computeInstanceRestoreProperties)
  {
    $this->computeInstanceRestoreProperties = $computeInstanceRestoreProperties;
  }
  
  public function getComputeInstanceRestoreProperties()
  {
    return $this->computeInstanceRestoreProperties;
  }
  
  public function setComputeInstanceTargetEnvironment(ComputeInstanceTargetEnvironment $computeInstanceTargetEnvironment)
  {
    $this->computeInstanceTargetEnvironment = $computeInstanceTargetEnvironment;
  }
  
  public function getComputeInstanceTargetEnvironment()
  {
    return $this->computeInstanceTargetEnvironment;
  }
  
  public function setDiskRestoreProperties(DiskRestoreProperties $diskRestoreProperties)
  {
    $this->diskRestoreProperties = $diskRestoreProperties;
  }
  
  public function getDiskRestoreProperties()
  {
    return $this->diskRestoreProperties;
  }
  
  public function setDiskTargetEnvironment(DiskTargetEnvironment $diskTargetEnvironment)
  {
    $this->diskTargetEnvironment = $diskTargetEnvironment;
  }
  
  public function getDiskTargetEnvironment()
  {
    return $this->diskTargetEnvironment;
  }
  
  public function setRegionDiskTargetEnvironment(RegionDiskTargetEnvironment $regionDiskTargetEnvironment)
  {
    $this->regionDiskTargetEnvironment = $regionDiskTargetEnvironment;
  }
  
  public function getRegionDiskTargetEnvironment()
  {
    return $this->regionDiskTargetEnvironment;
  }
  
  public function setRequestId($requestId)
  {
    $this->requestId = $requestId;
  }
  
  public function getRequestId()
  {
    return $this->requestId;
  }
}


class_alias(RestoreBackupRequest::class, 'Google_Service_Backupdr_RestoreBackupRequest');
