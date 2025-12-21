<?php


namespace Google\Service\Dfareporting;

class RemarketingListsListResponse extends \Google\Collection
{
  protected $collection_key = 'remarketingLists';
  
  public $kind;
  
  public $nextPageToken;
  protected $remarketingListsType = RemarketingList::class;
  protected $remarketingListsDataType = 'array';

  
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
  
  public function setRemarketingLists($remarketingLists)
  {
    $this->remarketingLists = $remarketingLists;
  }
  
  public function getRemarketingLists()
  {
    return $this->remarketingLists;
  }
}


class_alias(RemarketingListsListResponse::class, 'Google_Service_Dfareporting_RemarketingListsListResponse');
