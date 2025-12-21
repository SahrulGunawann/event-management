<?php


namespace Google\Service\Dfareporting;

class RemarketingListShare extends \Google\Collection
{
  protected $collection_key = 'sharedAdvertiserIds';
  
  public $kind;
  
  public $remarketingListId;
  
  public $sharedAccountIds;
  
  public $sharedAdvertiserIds;

  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setRemarketingListId($remarketingListId)
  {
    $this->remarketingListId = $remarketingListId;
  }
  
  public function getRemarketingListId()
  {
    return $this->remarketingListId;
  }
  
  public function setSharedAccountIds($sharedAccountIds)
  {
    $this->sharedAccountIds = $sharedAccountIds;
  }
  
  public function getSharedAccountIds()
  {
    return $this->sharedAccountIds;
  }
  
  public function setSharedAdvertiserIds($sharedAdvertiserIds)
  {
    $this->sharedAdvertiserIds = $sharedAdvertiserIds;
  }
  
  public function getSharedAdvertiserIds()
  {
    return $this->sharedAdvertiserIds;
  }
}


class_alias(RemarketingListShare::class, 'Google_Service_Dfareporting_RemarketingListShare');
