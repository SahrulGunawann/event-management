<?php


namespace Google\Service\PaymentsResellerSubscription;

class GoogleCloudPaymentsResellerSubscriptionV1EntitleSubscriptionRequest extends \Google\Collection
{
  protected $collection_key = 'lineItemEntitlementDetails';
  protected $lineItemEntitlementDetailsType = GoogleCloudPaymentsResellerSubscriptionV1EntitleSubscriptionRequestLineItemEntitlementDetails::class;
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


class_alias(GoogleCloudPaymentsResellerSubscriptionV1EntitleSubscriptionRequest::class, 'Google_Service_PaymentsResellerSubscription_GoogleCloudPaymentsResellerSubscriptionV1EntitleSubscriptionRequest');
