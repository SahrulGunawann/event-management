<?php


namespace Google\Service\Dfareporting;

class StudioCreative extends \Google\Collection
{
  
  public const FORMAT_UNKNOWN = 'UNKNOWN';
  
  public const FORMAT_BANNER = 'BANNER';
  
  public const FORMAT_EXPANDING = 'EXPANDING';
  
  public const FORMAT_INTERSTITIAL = 'INTERSTITIAL';
  
  public const FORMAT_VPAID_LINEAR_VIDEO = 'VPAID_LINEAR_VIDEO';
  
  public const STATUS_UNKNOWN_STATUS = 'UNKNOWN_STATUS';
  
  public const STATUS_IN_DEVELOPMENT = 'IN_DEVELOPMENT';
  
  public const STATUS_PUBLISHED = 'PUBLISHED';
  
  public const STATUS_QA_REJECTED = 'QA_REJECTED';
  
  public const STATUS_QA_APPROVED = 'QA_APPROVED';
  
  public const STATUS_TRAFFICKED = 'TRAFFICKED';
  protected $collection_key = 'assetIds';
  
  public $assetIds;
  
  public $backupImageAssetId;
  protected $createdInfoType = LastModifiedInfo::class;
  protected $createdInfoDataType = '';
  protected $dimensionType = StudioCreativeDimension::class;
  protected $dimensionDataType = '';
  
  public $dynamicProfileId;
  
  public $format;
  
  public $id;
  protected $lastModifiedInfoType = LastModifiedInfo::class;
  protected $lastModifiedInfoDataType = '';
  
  public $name;
  
  public $status;
  
  public $studioAccountId;
  
  public $studioAdvertiserId;
  
  public $studioCampaignId;

  
  public function setAssetIds($assetIds)
  {
    $this->assetIds = $assetIds;
  }
  
  public function getAssetIds()
  {
    return $this->assetIds;
  }
  
  public function setBackupImageAssetId($backupImageAssetId)
  {
    $this->backupImageAssetId = $backupImageAssetId;
  }
  
  public function getBackupImageAssetId()
  {
    return $this->backupImageAssetId;
  }
  
  public function setCreatedInfo(LastModifiedInfo $createdInfo)
  {
    $this->createdInfo = $createdInfo;
  }
  
  public function getCreatedInfo()
  {
    return $this->createdInfo;
  }
  
  public function setDimension(StudioCreativeDimension $dimension)
  {
    $this->dimension = $dimension;
  }
  
  public function getDimension()
  {
    return $this->dimension;
  }
  
  public function setDynamicProfileId($dynamicProfileId)
  {
    $this->dynamicProfileId = $dynamicProfileId;
  }
  
  public function getDynamicProfileId()
  {
    return $this->dynamicProfileId;
  }
  
  public function setFormat($format)
  {
    $this->format = $format;
  }
  
  public function getFormat()
  {
    return $this->format;
  }
  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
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
  
  public function setStudioAccountId($studioAccountId)
  {
    $this->studioAccountId = $studioAccountId;
  }
  
  public function getStudioAccountId()
  {
    return $this->studioAccountId;
  }
  
  public function setStudioAdvertiserId($studioAdvertiserId)
  {
    $this->studioAdvertiserId = $studioAdvertiserId;
  }
  
  public function getStudioAdvertiserId()
  {
    return $this->studioAdvertiserId;
  }
  
  public function setStudioCampaignId($studioCampaignId)
  {
    $this->studioCampaignId = $studioCampaignId;
  }
  
  public function getStudioCampaignId()
  {
    return $this->studioCampaignId;
  }
}


class_alias(StudioCreative::class, 'Google_Service_Dfareporting_StudioCreative');
