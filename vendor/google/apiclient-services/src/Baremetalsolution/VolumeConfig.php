<?php


namespace Google\Service\Baremetalsolution;

class VolumeConfig extends \Google\Collection
{
  
  public const PERFORMANCE_TIER_VOLUME_PERFORMANCE_TIER_UNSPECIFIED = 'VOLUME_PERFORMANCE_TIER_UNSPECIFIED';
  
  public const PERFORMANCE_TIER_VOLUME_PERFORMANCE_TIER_SHARED = 'VOLUME_PERFORMANCE_TIER_SHARED';
  
  public const PERFORMANCE_TIER_VOLUME_PERFORMANCE_TIER_ASSIGNED = 'VOLUME_PERFORMANCE_TIER_ASSIGNED';
  
  public const PERFORMANCE_TIER_VOLUME_PERFORMANCE_TIER_HT = 'VOLUME_PERFORMANCE_TIER_HT';
  
  public const PERFORMANCE_TIER_VOLUME_PERFORMANCE_TIER_QOS2_PERFORMANCE = 'VOLUME_PERFORMANCE_TIER_QOS2_PERFORMANCE';
  
  public const PROTOCOL_PROTOCOL_UNSPECIFIED = 'PROTOCOL_UNSPECIFIED';
  
  public const PROTOCOL_PROTOCOL_FC = 'PROTOCOL_FC';
  
  public const PROTOCOL_PROTOCOL_NFS = 'PROTOCOL_NFS';
  
  public const TYPE_TYPE_UNSPECIFIED = 'TYPE_UNSPECIFIED';
  
  public const TYPE_FLASH = 'FLASH';
  
  public const TYPE_DISK = 'DISK';
  protected $collection_key = 'nfsExports';
  
  public $gcpService;
  
  public $id;
  protected $lunRangesType = LunRange::class;
  protected $lunRangesDataType = 'array';
  
  public $machineIds;
  
  public $name;
  protected $nfsExportsType = NfsExport::class;
  protected $nfsExportsDataType = 'array';
  
  public $performanceTier;
  
  public $protocol;
  
  public $sizeGb;
  
  public $snapshotsEnabled;
  
  public $type;
  
  public $userNote;

  
  public function setGcpService($gcpService)
  {
    $this->gcpService = $gcpService;
  }
  
  public function getGcpService()
  {
    return $this->gcpService;
  }
  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setLunRanges($lunRanges)
  {
    $this->lunRanges = $lunRanges;
  }
  
  public function getLunRanges()
  {
    return $this->lunRanges;
  }
  
  public function setMachineIds($machineIds)
  {
    $this->machineIds = $machineIds;
  }
  
  public function getMachineIds()
  {
    return $this->machineIds;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setNfsExports($nfsExports)
  {
    $this->nfsExports = $nfsExports;
  }
  
  public function getNfsExports()
  {
    return $this->nfsExports;
  }
  
  public function setPerformanceTier($performanceTier)
  {
    $this->performanceTier = $performanceTier;
  }
  
  public function getPerformanceTier()
  {
    return $this->performanceTier;
  }
  
  public function setProtocol($protocol)
  {
    $this->protocol = $protocol;
  }
  
  public function getProtocol()
  {
    return $this->protocol;
  }
  
  public function setSizeGb($sizeGb)
  {
    $this->sizeGb = $sizeGb;
  }
  
  public function getSizeGb()
  {
    return $this->sizeGb;
  }
  
  public function setSnapshotsEnabled($snapshotsEnabled)
  {
    $this->snapshotsEnabled = $snapshotsEnabled;
  }
  
  public function getSnapshotsEnabled()
  {
    return $this->snapshotsEnabled;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
  
  public function setUserNote($userNote)
  {
    $this->userNote = $userNote;
  }
  
  public function getUserNote()
  {
    return $this->userNote;
  }
}


class_alias(VolumeConfig::class, 'Google_Service_Baremetalsolution_VolumeConfig');
