<?php


namespace Google\Service\Cloudchannel;

class GoogleCloudChannelV1BillingAccountPurchaseInfo extends \Google\Model
{
  protected $billingAccountType = GoogleCloudChannelV1BillingAccount::class;
  protected $billingAccountDataType = '';

  
  public function setBillingAccount(GoogleCloudChannelV1BillingAccount $billingAccount)
  {
    $this->billingAccount = $billingAccount;
  }
  
  public function getBillingAccount()
  {
    return $this->billingAccount;
  }
}


class_alias(GoogleCloudChannelV1BillingAccountPurchaseInfo::class, 'Google_Service_Cloudchannel_GoogleCloudChannelV1BillingAccountPurchaseInfo');
