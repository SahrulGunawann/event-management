<?php


namespace Google\Service\Cloudchannel;

class GoogleCloudChannelV1ListSkuGroupsResponse extends \Google\Collection
{
  protected $collection_key = 'skuGroups';
  
  public $nextPageToken;
  protected $skuGroupsType = GoogleCloudChannelV1SkuGroup::class;
  protected $skuGroupsDataType = 'array';

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setSkuGroups($skuGroups)
  {
    $this->skuGroups = $skuGroups;
  }
  
  public function getSkuGroups()
  {
    return $this->skuGroups;
  }
}


class_alias(GoogleCloudChannelV1ListSkuGroupsResponse::class, 'Google_Service_Cloudchannel_GoogleCloudChannelV1ListSkuGroupsResponse');
