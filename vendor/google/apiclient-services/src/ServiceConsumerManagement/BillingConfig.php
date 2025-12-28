<?php


namespace Google\Service\ServiceConsumerManagement;

class BillingConfig extends \Google\Model
{
  
  public $billingAccount;

  
  public function setBillingAccount($billingAccount)
  {
    $this->billingAccount = $billingAccount;
  }
  
  public function getBillingAccount()
  {
    return $this->billingAccount;
  }
}


class_alias(BillingConfig::class, 'Google_Service_ServiceConsumerManagement_BillingConfig');
