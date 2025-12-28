<?php


namespace Google\Service\YouTube;

class ChannelToStoreLinkDetailsBillingDetails extends \Google\Model
{
  public const BILLING_STATUS_billingStatusUnspecified = 'billingStatusUnspecified';
  public const BILLING_STATUS_billingStatusPending = 'billingStatusPending';
  public const BILLING_STATUS_billingStatusActive = 'billingStatusActive';
  public const BILLING_STATUS_billingStatusInactive = 'billingStatusInactive';
  
  public $billingStatus;

  
  public function setBillingStatus($billingStatus)
  {
    $this->billingStatus = $billingStatus;
  }
  
  public function getBillingStatus()
  {
    return $this->billingStatus;
  }
}


class_alias(ChannelToStoreLinkDetailsBillingDetails::class, 'Google_Service_YouTube_ChannelToStoreLinkDetailsBillingDetails');
