<?php


namespace Google\Service\Dfareporting;

class PlacementGroup extends \Google\Collection
{
  public const ACTIVE_STATUS_PLACEMENT_STATUS_UNKNOWN = 'PLACEMENT_STATUS_UNKNOWN';
  public const ACTIVE_STATUS_PLACEMENT_STATUS_ACTIVE = 'PLACEMENT_STATUS_ACTIVE';
  public const ACTIVE_STATUS_PLACEMENT_STATUS_INACTIVE = 'PLACEMENT_STATUS_INACTIVE';
  public const ACTIVE_STATUS_PLACEMENT_STATUS_ARCHIVED = 'PLACEMENT_STATUS_ARCHIVED';
  public const ACTIVE_STATUS_PLACEMENT_STATUS_PERMANENTLY_ARCHIVED = 'PLACEMENT_STATUS_PERMANENTLY_ARCHIVED';
  
  public const PLACEMENT_GROUP_TYPE_PLACEMENT_PACKAGE = 'PLACEMENT_PACKAGE';
  
  public const PLACEMENT_GROUP_TYPE_PLACEMENT_ROADBLOCK = 'PLACEMENT_ROADBLOCK';
  protected $collection_key = 'childPlacementIds';
  
  public $accountId;
  
  public $activeStatus;
  
  public $advertiserId;
  protected $advertiserIdDimensionValueType = DimensionValue::class;
  protected $advertiserIdDimensionValueDataType = '';
  
  public $campaignId;
  protected $campaignIdDimensionValueType = DimensionValue::class;
  protected $campaignIdDimensionValueDataType = '';
  
  public $childPlacementIds;
  
  public $comment;
  
  public $contentCategoryId;
  protected $createInfoType = LastModifiedInfo::class;
  protected $createInfoDataType = '';
  
  public $directorySiteId;
  protected $directorySiteIdDimensionValueType = DimensionValue::class;
  protected $directorySiteIdDimensionValueDataType = '';
  
  public $externalId;
  
  public $id;
  protected $idDimensionValueType = DimensionValue::class;
  protected $idDimensionValueDataType = '';
  
  public $kind;
  protected $lastModifiedInfoType = LastModifiedInfo::class;
  protected $lastModifiedInfoDataType = '';
  
  public $name;
  
  public $placementGroupType;
  
  public $placementStrategyId;
  protected $pricingScheduleType = PricingSchedule::class;
  protected $pricingScheduleDataType = '';
  
  public $primaryPlacementId;
  protected $primaryPlacementIdDimensionValueType = DimensionValue::class;
  protected $primaryPlacementIdDimensionValueDataType = '';
  
  public $siteId;
  protected $siteIdDimensionValueType = DimensionValue::class;
  protected $siteIdDimensionValueDataType = '';
  
  public $subaccountId;

  
  public function setAccountId($accountId)
  {
    $this->accountId = $accountId;
  }
  
  public function getAccountId()
  {
    return $this->accountId;
  }
  
  public function setActiveStatus($activeStatus)
  {
    $this->activeStatus = $activeStatus;
  }
  
  public function getActiveStatus()
  {
    return $this->activeStatus;
  }
  
  public function setAdvertiserId($advertiserId)
  {
    $this->advertiserId = $advertiserId;
  }
  
  public function getAdvertiserId()
  {
    return $this->advertiserId;
  }
  
  public function setAdvertiserIdDimensionValue(DimensionValue $advertiserIdDimensionValue)
  {
    $this->advertiserIdDimensionValue = $advertiserIdDimensionValue;
  }
  
  public function getAdvertiserIdDimensionValue()
  {
    return $this->advertiserIdDimensionValue;
  }
  
  public function setCampaignId($campaignId)
  {
    $this->campaignId = $campaignId;
  }
  
  public function getCampaignId()
  {
    return $this->campaignId;
  }
  
  public function setCampaignIdDimensionValue(DimensionValue $campaignIdDimensionValue)
  {
    $this->campaignIdDimensionValue = $campaignIdDimensionValue;
  }
  
  public function getCampaignIdDimensionValue()
  {
    return $this->campaignIdDimensionValue;
  }
  
  public function setChildPlacementIds($childPlacementIds)
  {
    $this->childPlacementIds = $childPlacementIds;
  }
  
  public function getChildPlacementIds()
  {
    return $this->childPlacementIds;
  }
  
  public function setComment($comment)
  {
    $this->comment = $comment;
  }
  
  public function getComment()
  {
    return $this->comment;
  }
  
  public function setContentCategoryId($contentCategoryId)
  {
    $this->contentCategoryId = $contentCategoryId;
  }
  
  public function getContentCategoryId()
  {
    return $this->contentCategoryId;
  }
  
  public function setCreateInfo(LastModifiedInfo $createInfo)
  {
    $this->createInfo = $createInfo;
  }
  
  public function getCreateInfo()
  {
    return $this->createInfo;
  }
  
  public function setDirectorySiteId($directorySiteId)
  {
    $this->directorySiteId = $directorySiteId;
  }
  
  public function getDirectorySiteId()
  {
    return $this->directorySiteId;
  }
  
  public function setDirectorySiteIdDimensionValue(DimensionValue $directorySiteIdDimensionValue)
  {
    $this->directorySiteIdDimensionValue = $directorySiteIdDimensionValue;
  }
  
  public function getDirectorySiteIdDimensionValue()
  {
    return $this->directorySiteIdDimensionValue;
  }
  
  public function setExternalId($externalId)
  {
    $this->externalId = $externalId;
  }
  
  public function getExternalId()
  {
    return $this->externalId;
  }
  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setIdDimensionValue(DimensionValue $idDimensionValue)
  {
    $this->idDimensionValue = $idDimensionValue;
  }
  
  public function getIdDimensionValue()
  {
    return $this->idDimensionValue;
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
  
  public function setPlacementGroupType($placementGroupType)
  {
    $this->placementGroupType = $placementGroupType;
  }
  
  public function getPlacementGroupType()
  {
    return $this->placementGroupType;
  }
  
  public function setPlacementStrategyId($placementStrategyId)
  {
    $this->placementStrategyId = $placementStrategyId;
  }
  
  public function getPlacementStrategyId()
  {
    return $this->placementStrategyId;
  }
  
  public function setPricingSchedule(PricingSchedule $pricingSchedule)
  {
    $this->pricingSchedule = $pricingSchedule;
  }
  
  public function getPricingSchedule()
  {
    return $this->pricingSchedule;
  }
  
  public function setPrimaryPlacementId($primaryPlacementId)
  {
    $this->primaryPlacementId = $primaryPlacementId;
  }
  
  public function getPrimaryPlacementId()
  {
    return $this->primaryPlacementId;
  }
  
  public function setPrimaryPlacementIdDimensionValue(DimensionValue $primaryPlacementIdDimensionValue)
  {
    $this->primaryPlacementIdDimensionValue = $primaryPlacementIdDimensionValue;
  }
  
  public function getPrimaryPlacementIdDimensionValue()
  {
    return $this->primaryPlacementIdDimensionValue;
  }
  
  public function setSiteId($siteId)
  {
    $this->siteId = $siteId;
  }
  
  public function getSiteId()
  {
    return $this->siteId;
  }
  
  public function setSiteIdDimensionValue(DimensionValue $siteIdDimensionValue)
  {
    $this->siteIdDimensionValue = $siteIdDimensionValue;
  }
  
  public function getSiteIdDimensionValue()
  {
    return $this->siteIdDimensionValue;
  }
  
  public function setSubaccountId($subaccountId)
  {
    $this->subaccountId = $subaccountId;
  }
  
  public function getSubaccountId()
  {
    return $this->subaccountId;
  }
}


class_alias(PlacementGroup::class, 'Google_Service_Dfareporting_PlacementGroup');
