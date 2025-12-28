<?php


namespace Google\Service\Compute;

class InstantSnapshot extends \Google\Model
{
  
  public const ARCHITECTURE_ARCHITECTURE_UNSPECIFIED = 'ARCHITECTURE_UNSPECIFIED';
  
  public const ARCHITECTURE_ARM64 = 'ARM64';
  
  public const ARCHITECTURE_X86_64 = 'X86_64';
  
  public const STATUS_CREATING = 'CREATING';
  
  public const STATUS_DELETING = 'DELETING';
  
  public const STATUS_FAILED = 'FAILED';
  
  public const STATUS_READY = 'READY';
  
  public const STATUS_UNAVAILABLE = 'UNAVAILABLE';
  
  public $architecture;
  
  public $creationTimestamp;
  
  public $description;
  
  public $diskSizeGb;
  
  public $id;
  
  public $kind;
  
  public $labelFingerprint;
  
  public $labels;
  
  public $name;
  
  public $region;
  protected $resourceStatusType = InstantSnapshotResourceStatus::class;
  protected $resourceStatusDataType = '';
  
  public $satisfiesPzi;
  
  public $satisfiesPzs;
  
  public $selfLink;
  
  public $selfLinkWithId;
  
  public $sourceDisk;
  
  public $sourceDiskId;
  
  public $status;
  
  public $zone;

  
  public function setArchitecture($architecture)
  {
    $this->architecture = $architecture;
  }
  
  public function getArchitecture()
  {
    return $this->architecture;
  }
  
  public function setCreationTimestamp($creationTimestamp)
  {
    $this->creationTimestamp = $creationTimestamp;
  }
  
  public function getCreationTimestamp()
  {
    return $this->creationTimestamp;
  }
  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setDiskSizeGb($diskSizeGb)
  {
    $this->diskSizeGb = $diskSizeGb;
  }
  
  public function getDiskSizeGb()
  {
    return $this->diskSizeGb;
  }
  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setLabelFingerprint($labelFingerprint)
  {
    $this->labelFingerprint = $labelFingerprint;
  }
  
  public function getLabelFingerprint()
  {
    return $this->labelFingerprint;
  }
  
  public function setLabels($labels)
  {
    $this->labels = $labels;
  }
  
  public function getLabels()
  {
    return $this->labels;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setRegion($region)
  {
    $this->region = $region;
  }
  
  public function getRegion()
  {
    return $this->region;
  }
  
  public function setResourceStatus(InstantSnapshotResourceStatus $resourceStatus)
  {
    $this->resourceStatus = $resourceStatus;
  }
  
  public function getResourceStatus()
  {
    return $this->resourceStatus;
  }
  
  public function setSatisfiesPzi($satisfiesPzi)
  {
    $this->satisfiesPzi = $satisfiesPzi;
  }
  
  public function getSatisfiesPzi()
  {
    return $this->satisfiesPzi;
  }
  
  public function setSatisfiesPzs($satisfiesPzs)
  {
    $this->satisfiesPzs = $satisfiesPzs;
  }
  
  public function getSatisfiesPzs()
  {
    return $this->satisfiesPzs;
  }
  
  public function setSelfLink($selfLink)
  {
    $this->selfLink = $selfLink;
  }
  
  public function getSelfLink()
  {
    return $this->selfLink;
  }
  
  public function setSelfLinkWithId($selfLinkWithId)
  {
    $this->selfLinkWithId = $selfLinkWithId;
  }
  
  public function getSelfLinkWithId()
  {
    return $this->selfLinkWithId;
  }
  
  public function setSourceDisk($sourceDisk)
  {
    $this->sourceDisk = $sourceDisk;
  }
  
  public function getSourceDisk()
  {
    return $this->sourceDisk;
  }
  
  public function setSourceDiskId($sourceDiskId)
  {
    $this->sourceDiskId = $sourceDiskId;
  }
  
  public function getSourceDiskId()
  {
    return $this->sourceDiskId;
  }
  
  public function setStatus($status)
  {
    $this->status = $status;
  }
  
  public function getStatus()
  {
    return $this->status;
  }
  
  public function setZone($zone)
  {
    $this->zone = $zone;
  }
  
  public function getZone()
  {
    return $this->zone;
  }
}


class_alias(InstantSnapshot::class, 'Google_Service_Compute_InstantSnapshot');
