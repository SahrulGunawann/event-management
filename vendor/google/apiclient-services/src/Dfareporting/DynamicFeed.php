<?php


namespace Google\Service\Dfareporting;

class DynamicFeed extends \Google\Model
{
  
  public const STATUS_STATUS_UNKNOWN = 'STATUS_UNKNOWN';
  
  public const STATUS_ACTIVE = 'ACTIVE';
  
  public const STATUS_INACTIVE = 'INACTIVE';
  
  public const STATUS_DELETED = 'DELETED';
  protected $contentSourceType = ContentSource::class;
  protected $contentSourceDataType = '';
  protected $createInfoType = LastModifiedInfo::class;
  protected $createInfoDataType = '';
  
  public $dynamicFeedId;
  
  public $dynamicFeedName;
  protected $elementType = Element::class;
  protected $elementDataType = '';
  protected $feedIngestionStatusType = FeedIngestionStatus::class;
  protected $feedIngestionStatusDataType = '';
  protected $feedScheduleType = FeedSchedule::class;
  protected $feedScheduleDataType = '';
  
  public $hasPublished;
  protected $lastModifiedInfoType = LastModifiedInfo::class;
  protected $lastModifiedInfoDataType = '';
  
  public $status;
  
  public $studioAdvertiserId;

  
  public function setContentSource(ContentSource $contentSource)
  {
    $this->contentSource = $contentSource;
  }
  
  public function getContentSource()
  {
    return $this->contentSource;
  }
  
  public function setCreateInfo(LastModifiedInfo $createInfo)
  {
    $this->createInfo = $createInfo;
  }
  
  public function getCreateInfo()
  {
    return $this->createInfo;
  }
  
  public function setDynamicFeedId($dynamicFeedId)
  {
    $this->dynamicFeedId = $dynamicFeedId;
  }
  
  public function getDynamicFeedId()
  {
    return $this->dynamicFeedId;
  }
  
  public function setDynamicFeedName($dynamicFeedName)
  {
    $this->dynamicFeedName = $dynamicFeedName;
  }
  
  public function getDynamicFeedName()
  {
    return $this->dynamicFeedName;
  }
  
  public function setElement(Element $element)
  {
    $this->element = $element;
  }
  
  public function getElement()
  {
    return $this->element;
  }
  
  public function setFeedIngestionStatus(FeedIngestionStatus $feedIngestionStatus)
  {
    $this->feedIngestionStatus = $feedIngestionStatus;
  }
  
  public function getFeedIngestionStatus()
  {
    return $this->feedIngestionStatus;
  }
  
  public function setFeedSchedule(FeedSchedule $feedSchedule)
  {
    $this->feedSchedule = $feedSchedule;
  }
  
  public function getFeedSchedule()
  {
    return $this->feedSchedule;
  }
  
  public function setHasPublished($hasPublished)
  {
    $this->hasPublished = $hasPublished;
  }
  
  public function getHasPublished()
  {
    return $this->hasPublished;
  }
  
  public function setLastModifiedInfo(LastModifiedInfo $lastModifiedInfo)
  {
    $this->lastModifiedInfo = $lastModifiedInfo;
  }
  
  public function getLastModifiedInfo()
  {
    return $this->lastModifiedInfo;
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


class_alias(DynamicFeed::class, 'Google_Service_Dfareporting_DynamicFeed');
