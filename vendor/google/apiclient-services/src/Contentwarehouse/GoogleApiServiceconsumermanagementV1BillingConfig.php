<?php


namespace Google\Service\Contentwarehouse;

class GoogleApiServiceconsumermanagementV1BillingConfig extends \Google\Model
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


class_alias(GoogleApiServiceconsumermanagementV1BillingConfig::class, 'Google_Service_Contentwarehouse_GoogleApiServiceconsumermanagementV1BillingConfig');
