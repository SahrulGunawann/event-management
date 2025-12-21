<?php


namespace Google\Service\PaymentsResellerSubscription;

class EntitleSubscriptionRequest extends \Google\Collection
{
  protected $collection_key = 'lineItemEntitlementDetails';
  protected $lineItemEntitlementDetailsType = EntitleSubscriptionRequestLineItemEntitlementDetails::class;
  protected $lineItemEntitlementDetailsDataType = 'array';

  
  public function setLineItemEntitlementDetails($lineItemEntitlementDetails)
  {
    $this->lineItemEntitlementDetails = $lineItemEntitlementDetails;
  }
  
  public function getLineItemEntitlementDetails()
  {
    return $this->lineItemEntitlementDetails;
  }
}


class_alias(EntitleSubscriptionRequest::class, 'Google_Service_PaymentsResellerSubscription_EntitleSubscriptionRequest');
