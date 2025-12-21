<?php


namespace Google\Service\Css;

class ListQuotaGroupsResponse extends \Google\Collection
{
  protected $collection_key = 'quotaGroups';
  
  public $nextPageToken;
  protected $quotaGroupsType = QuotaGroup::class;
  protected $quotaGroupsDataType = 'array';

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setQuotaGroups($quotaGroups)
  {
    $this->quotaGroups = $quotaGroups;
  }
  
  public function getQuotaGroups()
  {
    return $this->quotaGroups;
  }
}


class_alias(ListQuotaGroupsResponse::class, 'Google_Service_Css_ListQuotaGroupsResponse');
