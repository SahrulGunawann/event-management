<?php


namespace Google\Service\MigrationCenterAPI;

class VmwarePlatformDetails extends \Google\Model
{
  
  public const ESX_HYPERTHREADING_HYPERTHREADING_STATUS_UNSPECIFIED = 'HYPERTHREADING_STATUS_UNSPECIFIED';
  
  public const ESX_HYPERTHREADING_HYPERTHREADING_STATUS_DISABLED = 'HYPERTHREADING_STATUS_DISABLED';
  
  public const ESX_HYPERTHREADING_HYPERTHREADING_STATUS_ENABLED = 'HYPERTHREADING_STATUS_ENABLED';
  
  public $esxHyperthreading;
  
  public $esxVersion;
  
  public $osid;
  
  public $vcenterFolder;
  
  public $vcenterUri;
  
  public $vcenterVersion;
  
  public $vcenterVmId;

  
  public function setEsxHyperthreading($esxHyperthreading)
  {
    $this->esxHyperthreading = $esxHyperthreading;
  }
  
  public function getEsxHyperthreading()
  {
    return $this->esxHyperthreading;
  }
  
  public function setEsxVersion($esxVersion)
  {
    $this->esxVersion = $esxVersion;
  }
  
  public function getEsxVersion()
  {
    return $this->esxVersion;
  }
  
  public function setOsid($osid)
  {
    $this->osid = $osid;
  }
  
  public function getOsid()
  {
    return $this->osid;
  }
  
  public function setVcenterFolder($vcenterFolder)
  {
    $this->vcenterFolder = $vcenterFolder;
  }
  
  public function getVcenterFolder()
  {
    return $this->vcenterFolder;
  }
  
  public function setVcenterUri($vcenterUri)
  {
    $this->vcenterUri = $vcenterUri;
  }
  
  public function getVcenterUri()
  {
    return $this->vcenterUri;
  }
  
  public function setVcenterVersion($vcenterVersion)
  {
    $this->vcenterVersion = $vcenterVersion;
  }
  
  public function getVcenterVersion()
  {
    return $this->vcenterVersion;
  }
  
  public function setVcenterVmId($vcenterVmId)
  {
    $this->vcenterVmId = $vcenterVmId;
  }
  
  public function getVcenterVmId()
  {
    return $this->vcenterVmId;
  }
}


class_alias(VmwarePlatformDetails::class, 'Google_Service_MigrationCenterAPI_VmwarePlatformDetails');
