<?php


namespace Google\Service\Cloudchannel;

class GoogleCloudChannelV1CheckCloudIdentityAccountsExistResponse extends \Google\Collection
{
  protected $collection_key = 'cloudIdentityAccounts';
  protected $cloudIdentityAccountsType = GoogleCloudChannelV1CloudIdentityCustomerAccount::class;
  protected $cloudIdentityAccountsDataType = 'array';

  
  public function setCloudIdentityAccounts($cloudIdentityAccounts)
  {
    $this->cloudIdentityAccounts = $cloudIdentityAccounts;
  }
  
  public function getCloudIdentityAccounts()
  {
    return $this->cloudIdentityAccounts;
  }
}


class_alias(GoogleCloudChannelV1CheckCloudIdentityAccountsExistResponse::class, 'Google_Service_Cloudchannel_GoogleCloudChannelV1CheckCloudIdentityAccountsExistResponse');
