<?php


namespace Google\Service\Merchant;

class MerchantReviewStatus extends \Google\Collection
{
  protected $collection_key = 'itemLevelIssues';
  
  public $createTime;
  protected $destinationStatusesType = MerchantReviewDestinationStatus::class;
  protected $destinationStatusesDataType = 'array';
  protected $itemLevelIssuesType = MerchantReviewItemLevelIssue::class;
  protected $itemLevelIssuesDataType = 'array';
  
  public $lastUpdateTime;

  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setDestinationStatuses($destinationStatuses)
  {
    $this->destinationStatuses = $destinationStatuses;
  }
  
  public function getDestinationStatuses()
  {
    return $this->destinationStatuses;
  }
  
  public function setItemLevelIssues($itemLevelIssues)
  {
    $this->itemLevelIssues = $itemLevelIssues;
  }
  
  public function getItemLevelIssues()
  {
    return $this->itemLevelIssues;
  }
  
  public function setLastUpdateTime($lastUpdateTime)
  {
    $this->lastUpdateTime = $lastUpdateTime;
  }
  
  public function getLastUpdateTime()
  {
    return $this->lastUpdateTime;
  }
}


class_alias(MerchantReviewStatus::class, 'Google_Service_Merchant_MerchantReviewStatus');
