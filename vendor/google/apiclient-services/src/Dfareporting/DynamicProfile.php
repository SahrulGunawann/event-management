<?php


namespace Google\Service\Dfareporting;

class DynamicProfile extends \Google\Model
{
  
  public const ARCHIVE_STATUS_ARCHIVE_STATUS_UNKNOWN = 'ARCHIVE_STATUS_UNKNOWN';
  
  public const ARCHIVE_STATUS_UNARCHIVED = 'UNARCHIVED';
  
  public const ARCHIVE_STATUS_ARCHIVED = 'ARCHIVED';
  
  public const STATUS_STATUS_UNKNOWN = 'STATUS_UNKNOWN';
  
  public const STATUS_ACTIVE = 'ACTIVE';
  
  public const STATUS_INACTIVE = 'INACTIVE';
  
  public const STATUS_DELETED = 'DELETED';
  protected $activeType = DynamicProfileVersion::class;
  protected $activeDataType = '';
  
  public $archiveStatus;
  protected $createInfoType = LastModifiedInfo::class;
  protected $createInfoDataType = '';
  
  public $description;
  protected $draftType = DynamicProfileVersion::class;
  protected $draftDataType = '';
  
  public $dynamicProfileId;
  
  public $kind;
  protected $lastModifiedInfoType = LastModifiedInfo::class;
  protected $lastModifiedInfoDataType = '';
  
  public $name;
  
  public $status;
  
  public $studioAdvertiserId;

  
  public function setActive(DynamicProfileVersion $active)
  {
    $this->active = $active;
  }
  
  public function getActive()
  {
    return $this->active;
  }
  
  public function setArchiveStatus($archiveStatus)
  {
    $this->archiveStatus = $archiveStatus;
  }
  
  public function getArchiveStatus()
  {
    return $this->archiveStatus;
  }
  
  public function setCreateInfo(LastModifiedInfo $createInfo)
  {
    $this->createInfo = $createInfo;
  }
  
  public function getCreateInfo()
  {
    return $this->createInfo;
  }
  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setDraft(DynamicProfileVersion $draft)
  {
    $this->draft = $draft;
  }
  
  public function getDraft()
  {
    return $this->draft;
  }
  
  public function setDynamicProfileId($dynamicProfileId)
  {
    $this->dynamicProfileId = $dynamicProfileId;
  }
  
  public function getDynamicProfileId()
  {
    return $this->dynamicProfileId;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setLastModifiedInfo(LastModifiedInfo $lastModifiedInfo)
  {
    $this->lastModifiedInfo = $lastModifiedInfo;
  }
  
  public function getLastModifiedInfo()
  {
    return $this->lastModifiedInfo;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setStatus($status)
  {
    $this->status = $status;
  }
  
  public function getStatus()
  {
    return $this->status;
  }
  
  public function setStudioAdvertiserId($studioAdvertiserId)
  {
    $this->studioAdvertiserId = $studioAdvertiserId;
  }
  
  public function getStudioAdvertiserId()
  {
    return $this->studioAdvertiserId;
  }
}


class_alias(DynamicProfile::class, 'Google_Service_Dfareporting_DynamicProfile');
