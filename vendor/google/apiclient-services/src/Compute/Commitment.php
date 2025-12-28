<?php


namespace Google\Service\Compute;

class Commitment extends \Google\Collection
{
  public const CATEGORY_CATEGORY_UNSPECIFIED = 'CATEGORY_UNSPECIFIED';
  public const CATEGORY_LICENSE = 'LICENSE';
  public const CATEGORY_MACHINE = 'MACHINE';
  public const PLAN_INVALID = 'INVALID';
  public const PLAN_THIRTY_SIX_MONTH = 'THIRTY_SIX_MONTH';
  public const PLAN_TWELVE_MONTH = 'TWELVE_MONTH';
  public const STATUS_ACTIVE = 'ACTIVE';
  
  public const STATUS_CANCELLED = 'CANCELLED';
  public const STATUS_CREATING = 'CREATING';
  public const STATUS_EXPIRED = 'EXPIRED';
  public const STATUS_NOT_YET_ACTIVE = 'NOT_YET_ACTIVE';
  public const TYPE_ACCELERATOR_OPTIMIZED = 'ACCELERATOR_OPTIMIZED';
  public const TYPE_ACCELERATOR_OPTIMIZED_A3 = 'ACCELERATOR_OPTIMIZED_A3';
  public const TYPE_ACCELERATOR_OPTIMIZED_A3_MEGA = 'ACCELERATOR_OPTIMIZED_A3_MEGA';
  public const TYPE_ACCELERATOR_OPTIMIZED_A3_ULTRA = 'ACCELERATOR_OPTIMIZED_A3_ULTRA';
  public const TYPE_ACCELERATOR_OPTIMIZED_A4 = 'ACCELERATOR_OPTIMIZED_A4';
  public const TYPE_COMPUTE_OPTIMIZED = 'COMPUTE_OPTIMIZED';
  public const TYPE_COMPUTE_OPTIMIZED_C2D = 'COMPUTE_OPTIMIZED_C2D';
  public const TYPE_COMPUTE_OPTIMIZED_C3 = 'COMPUTE_OPTIMIZED_C3';
  public const TYPE_COMPUTE_OPTIMIZED_C3D = 'COMPUTE_OPTIMIZED_C3D';
  public const TYPE_COMPUTE_OPTIMIZED_H3 = 'COMPUTE_OPTIMIZED_H3';
  public const TYPE_COMPUTE_OPTIMIZED_H4D = 'COMPUTE_OPTIMIZED_H4D';
  public const TYPE_GENERAL_PURPOSE = 'GENERAL_PURPOSE';
  public const TYPE_GENERAL_PURPOSE_C4 = 'GENERAL_PURPOSE_C4';
  public const TYPE_GENERAL_PURPOSE_C4A = 'GENERAL_PURPOSE_C4A';
  public const TYPE_GENERAL_PURPOSE_C4D = 'GENERAL_PURPOSE_C4D';
  public const TYPE_GENERAL_PURPOSE_E2 = 'GENERAL_PURPOSE_E2';
  public const TYPE_GENERAL_PURPOSE_N2 = 'GENERAL_PURPOSE_N2';
  public const TYPE_GENERAL_PURPOSE_N2D = 'GENERAL_PURPOSE_N2D';
  public const TYPE_GENERAL_PURPOSE_N4 = 'GENERAL_PURPOSE_N4';
  public const TYPE_GENERAL_PURPOSE_N4D = 'GENERAL_PURPOSE_N4D';
  public const TYPE_GENERAL_PURPOSE_T2D = 'GENERAL_PURPOSE_T2D';
  public const TYPE_GRAPHICS_OPTIMIZED = 'GRAPHICS_OPTIMIZED';
  public const TYPE_GRAPHICS_OPTIMIZED_G4 = 'GRAPHICS_OPTIMIZED_G4';
  public const TYPE_MEMORY_OPTIMIZED = 'MEMORY_OPTIMIZED';
  public const TYPE_MEMORY_OPTIMIZED_M3 = 'MEMORY_OPTIMIZED_M3';
  public const TYPE_MEMORY_OPTIMIZED_M4 = 'MEMORY_OPTIMIZED_M4';
  public const TYPE_MEMORY_OPTIMIZED_M4_6TB = 'MEMORY_OPTIMIZED_M4_6TB';
  public const TYPE_MEMORY_OPTIMIZED_X4_16TB = 'MEMORY_OPTIMIZED_X4_16TB';
  public const TYPE_MEMORY_OPTIMIZED_X4_24TB = 'MEMORY_OPTIMIZED_X4_24TB';
  public const TYPE_MEMORY_OPTIMIZED_X4_32TB = 'MEMORY_OPTIMIZED_X4_32TB';
  public const TYPE_STORAGE_OPTIMIZED_Z3 = 'STORAGE_OPTIMIZED_Z3';
  
  public const TYPE_TYPE_UNSPECIFIED = 'TYPE_UNSPECIFIED';
  protected $collection_key = 'resources';
  
  public $autoRenew;
  
  public $category;
  
  public $creationTimestamp;
  
  public $customEndTimestamp;
  
  public $description;
  
  public $endTimestamp;
  
  public $existingReservations;
  
  public $id;
  
  public $kind;
  protected $licenseResourceType = LicenseResourceCommitment::class;
  protected $licenseResourceDataType = '';
  
  public $mergeSourceCommitments;
  
  public $name;
  
  public $plan;
  
  public $region;
  protected $reservationsType = Reservation::class;
  protected $reservationsDataType = 'array';
  protected $resourceStatusType = CommitmentResourceStatus::class;
  protected $resourceStatusDataType = '';
  protected $resourcesType = ResourceCommitment::class;
  protected $resourcesDataType = 'array';
  
  public $selfLink;
  
  public $splitSourceCommitment;
  
  public $startTimestamp;
  
  public $status;
  
  public $statusMessage;
  
  public $type;

  
  public function setAutoRenew($autoRenew)
  {
    $this->autoRenew = $autoRenew;
  }
  
  public function getAutoRenew()
  {
    return $this->autoRenew;
  }
  
  public function setCategory($category)
  {
    $this->category = $category;
  }
  
  public function getCategory()
  {
    return $this->category;
  }
  
  public function setCreationTimestamp($creationTimestamp)
  {
    $this->creationTimestamp = $creationTimestamp;
  }
  
  public function getCreationTimestamp()
  {
    return $this->creationTimestamp;
  }
  
  public function setCustomEndTimestamp($customEndTimestamp)
  {
    $this->customEndTimestamp = $customEndTimestamp;
  }
  
  public function getCustomEndTimestamp()
  {
    return $this->customEndTimestamp;
  }
  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setEndTimestamp($endTimestamp)
  {
    $this->endTimestamp = $endTimestamp;
  }
  
  public function getEndTimestamp()
  {
    return $this->endTimestamp;
  }
  
  public function setExistingReservations($existingReservations)
  {
    $this->existingReservations = $existingReservations;
  }
  
  public function getExistingReservations()
  {
    return $this->existingReservations;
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
  
  public function setLicenseResource(LicenseResourceCommitment $licenseResource)
  {
    $this->licenseResource = $licenseResource;
  }
  
  public function getLicenseResource()
  {
    return $this->licenseResource;
  }
  
  public function setMergeSourceCommitments($mergeSourceCommitments)
  {
    $this->mergeSourceCommitments = $mergeSourceCommitments;
  }
  
  public function getMergeSourceCommitments()
  {
    return $this->mergeSourceCommitments;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setPlan($plan)
  {
    $this->plan = $plan;
  }
  
  public function getPlan()
  {
    return $this->plan;
  }
  
  public function setRegion($region)
  {
    $this->region = $region;
  }
  
  public function getRegion()
  {
    return $this->region;
  }
  
  public function setReservations($reservations)
  {
    $this->reservations = $reservations;
  }
  
  public function getReservations()
  {
    return $this->reservations;
  }
  
  public function setResourceStatus(CommitmentResourceStatus $resourceStatus)
  {
    $this->resourceStatus = $resourceStatus;
  }
  
  public function getResourceStatus()
  {
    return $this->resourceStatus;
  }
  
  public function setResources($resources)
  {
    $this->resources = $resources;
  }
  
  public function getResources()
  {
    return $this->resources;
  }
  
  public function setSelfLink($selfLink)
  {
    $this->selfLink = $selfLink;
  }
  
  public function getSelfLink()
  {
    return $this->selfLink;
  }
  
  public function setSplitSourceCommitment($splitSourceCommitment)
  {
    $this->splitSourceCommitment = $splitSourceCommitment;
  }
  
  public function getSplitSourceCommitment()
  {
    return $this->splitSourceCommitment;
  }
  
  public function setStartTimestamp($startTimestamp)
  {
    $this->startTimestamp = $startTimestamp;
  }
  
  public function getStartTimestamp()
  {
    return $this->startTimestamp;
  }
  
  public function setStatus($status)
  {
    $this->status = $status;
  }
  
  public function getStatus()
  {
    return $this->status;
  }
  
  public function setStatusMessage($statusMessage)
  {
    $this->statusMessage = $statusMessage;
  }
  
  public function getStatusMessage()
  {
    return $this->statusMessage;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
}


class_alias(Commitment::class, 'Google_Service_Compute_Commitment');
