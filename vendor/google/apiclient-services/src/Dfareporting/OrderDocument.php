<?php


namespace Google\Service\Dfareporting;

class OrderDocument extends \Google\Collection
{
  protected $collection_key = 'lastSentRecipients';
  
  public $accountId;
  
  public $advertiserId;
  
  public $amendedOrderDocumentId;
  
  public $approvedByUserProfileIds;
  
  public $cancelled;
  protected $createdInfoType = LastModifiedInfo::class;
  protected $createdInfoDataType = '';
  
  public $effectiveDate;
  
  public $id;
  
  public $kind;
  
  public $lastSentRecipients;
  
  public $lastSentTime;
  
  public $orderId;
  
  public $projectId;
  
  public $signed;
  
  public $subaccountId;
  
  public $title;
  
  public $type;

  
  public function setAccountId($accountId)
  {
    $this->accountId = $accountId;
  }
  
  public function getAccountId()
  {
    return $this->accountId;
  }
  
  public function setAdvertiserId($advertiserId)
  {
    $this->advertiserId = $advertiserId;
  }
  
  public function getAdvertiserId()
  {
    return $this->advertiserId;
  }
  
  public function setAmendedOrderDocumentId($amendedOrderDocumentId)
  {
    $this->amendedOrderDocumentId = $amendedOrderDocumentId;
  }
  
  public function getAmendedOrderDocumentId()
  {
    return $this->amendedOrderDocumentId;
  }
  
  public function setApprovedByUserProfileIds($approvedByUserProfileIds)
  {
    $this->approvedByUserProfileIds = $approvedByUserProfileIds;
  }
  
  public function getApprovedByUserProfileIds()
  {
    return $this->approvedByUserProfileIds;
  }
  
  public function setCancelled($cancelled)
  {
    $this->cancelled = $cancelled;
  }
  
  public function getCancelled()
  {
    return $this->cancelled;
  }
  
  public function setCreatedInfo(LastModifiedInfo $createdInfo)
  {
    $this->createdInfo = $createdInfo;
  }
  
  public function getCreatedInfo()
  {
    return $this->createdInfo;
  }
  
  public function setEffectiveDate($effectiveDate)
  {
    $this->effectiveDate = $effectiveDate;
  }
  
  public function getEffectiveDate()
  {
    return $this->effectiveDate;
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
  
  public function setLastSentRecipients($lastSentRecipients)
  {
    $this->lastSentRecipients = $lastSentRecipients;
  }
  
  public function getLastSentRecipients()
  {
    return $this->lastSentRecipients;
  }
  
  public function setLastSentTime($lastSentTime)
  {
    $this->lastSentTime = $lastSentTime;
  }
  
  public function getLastSentTime()
  {
    return $this->lastSentTime;
  }
  
  public function setOrderId($orderId)
  {
    $this->orderId = $orderId;
  }
  
  public function getOrderId()
  {
    return $this->orderId;
  }
  
  public function setProjectId($projectId)
  {
    $this->projectId = $projectId;
  }
  
  public function getProjectId()
  {
    return $this->projectId;
  }
  
  public function setSigned($signed)
  {
    $this->signed = $signed;
  }
  
  public function getSigned()
  {
    return $this->signed;
  }
  
  public function setSubaccountId($subaccountId)
  {
    $this->subaccountId = $subaccountId;
  }
  
  public function getSubaccountId()
  {
    return $this->subaccountId;
  }
  
  public function setTitle($title)
  {
    $this->title = $title;
  }
  
  public function getTitle()
  {
    return $this->title;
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


class_alias(OrderDocument::class, 'Google_Service_Dfareporting_OrderDocument');
