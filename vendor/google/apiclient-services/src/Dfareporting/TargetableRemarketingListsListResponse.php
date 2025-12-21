<?php


namespace Google\Service\Dfareporting;

class TargetableRemarketingListsListResponse extends \Google\Collection
{
  protected $collection_key = 'targetableRemarketingLists';
  
  public $kind;
  
  public $nextPageToken;
  protected $targetableRemarketingListsType = TargetableRemarketingList::class;
  protected $targetableRemarketingListsDataType = 'array';

  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setTargetableRemarketingLists($targetableRemarketingLists)
  {
    $this->targetableRemarketingLists = $targetableRemarketingLists;
  }
  
  public function getTargetableRemarketingLists()
  {
    return $this->targetableRemarketingLists;
  }
}


class_alias(TargetableRemarketingListsListResponse::class, 'Google_Service_Dfareporting_TargetableRemarketingListsListResponse');
