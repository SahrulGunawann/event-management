<?php


namespace Google\Service\Cloudchannel;

class GoogleCloudChannelV1alpha1TransferEntitlementsResponse extends \Google\Collection
{
  protected $collection_key = 'entitlements';
  protected $entitlementsType = GoogleCloudChannelV1alpha1Entitlement::class;
  protected $entitlementsDataType = 'array';

  
  public function setEntitlements($entitlements)
  {
    $this->entitlements = $entitlements;
  }
  
  public function getEntitlements()
  {
    return $this->entitlements;
  }
}


class_alias(GoogleCloudChannelV1alpha1TransferEntitlementsResponse::class, 'Google_Service_Cloudchannel_GoogleCloudChannelV1alpha1TransferEntitlementsResponse');
