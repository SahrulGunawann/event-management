<?php


namespace Google\Service\ShoppingContent;

class PromotionPromotionStatus extends \Google\Collection
{
  protected $collection_key = 'promotionIssue';
  
  public $creationDate;
  protected $destinationStatusesType = PromotionPromotionStatusDestinationStatus::class;
  protected $destinationStatusesDataType = 'array';
  
  public $lastUpdateDate;
  protected $promotionIssueType = PromotionPromotionStatusPromotionIssue::class;
  protected $promotionIssueDataType = 'array';

  
  public function setCreationDate($creationDate)
  {
    $this->creationDate = $creationDate;
  }
  
  public function getCreationDate()
  {
    return $this->creationDate;
  }
  
  public function setDestinationStatuses($destinationStatuses)
  {
    $this->destinationStatuses = $destinationStatuses;
  }
  
  public function getDestinationStatuses()
  {
    return $this->destinationStatuses;
  }
  
  public function setLastUpdateDate($lastUpdateDate)
  {
    $this->lastUpdateDate = $lastUpdateDate;
  }
  
  public function getLastUpdateDate()
  {
    return $this->lastUpdateDate;
  }
  
  public function setPromotionIssue($promotionIssue)
  {
    $this->promotionIssue = $promotionIssue;
  }
  
  public function getPromotionIssue()
  {
    return $this->promotionIssue;
  }
}


class_alias(PromotionPromotionStatus::class, 'Google_Service_ShoppingContent_PromotionPromotionStatus');
