<?php


namespace Google\Service\Cloudchannel;

class GoogleCloudChannelV1ListEntitlementChangesResponse extends \Google\Collection
{
  protected $collection_key = 'entitlementChanges';
  protected $entitlementChangesType = GoogleCloudChannelV1EntitlementChange::class;
  protected $entitlementChangesDataType = 'array';
  
  public $nextPageToken;

  
  public function setEntitlementChanges($entitlementChanges)
  {
    $this->entitlementChanges = $entitlementChanges;
  }
  
  public function getEntitlementChanges()
  {
    return $this->entitlementChanges;
  }
  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
}


class_alias(GoogleCloudChannelV1ListEntitlementChangesResponse::class, 'Google_Service_Cloudchannel_GoogleCloudChannelV1ListEntitlementChangesResponse');
