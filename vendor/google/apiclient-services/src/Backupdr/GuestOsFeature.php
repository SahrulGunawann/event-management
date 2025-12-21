<?php


namespace Google\Service\Backupdr;

class GuestOsFeature extends \Google\Model
{
  
  public const TYPE_FEATURE_TYPE_UNSPECIFIED = 'FEATURE_TYPE_UNSPECIFIED';
  
  public const TYPE_VIRTIO_SCSI_MULTIQUEUE = 'VIRTIO_SCSI_MULTIQUEUE';
  
  public const TYPE_WINDOWS = 'WINDOWS';
  
  public const TYPE_MULTI_IP_SUBNET = 'MULTI_IP_SUBNET';
  
  public const TYPE_UEFI_COMPATIBLE = 'UEFI_COMPATIBLE';
  
  public const TYPE_SECURE_BOOT = 'SECURE_BOOT';
  
  public const TYPE_GVNIC = 'GVNIC';
  
  public const TYPE_SEV_CAPABLE = 'SEV_CAPABLE';
  
  public const TYPE_BARE_METAL_LINUX_COMPATIBLE = 'BARE_METAL_LINUX_COMPATIBLE';
  
  public const TYPE_SUSPEND_RESUME_COMPATIBLE = 'SUSPEND_RESUME_COMPATIBLE';
  
  public const TYPE_SEV_LIVE_MIGRATABLE = 'SEV_LIVE_MIGRATABLE';
  
  public const TYPE_SEV_SNP_CAPABLE = 'SEV_SNP_CAPABLE';
  
  public const TYPE_TDX_CAPABLE = 'TDX_CAPABLE';
  
  public const TYPE_IDPF = 'IDPF';
  
  public const TYPE_SEV_LIVE_MIGRATABLE_V2 = 'SEV_LIVE_MIGRATABLE_V2';
  
  public $type;

  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
}


class_alias(GuestOsFeature::class, 'Google_Service_Backupdr_GuestOsFeature');
