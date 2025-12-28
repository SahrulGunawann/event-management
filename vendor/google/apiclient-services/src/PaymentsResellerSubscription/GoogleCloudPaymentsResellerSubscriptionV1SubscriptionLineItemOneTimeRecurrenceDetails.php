<?php


namespace Google\Service\PaymentsResellerSubscription;

class GoogleCloudPaymentsResellerSubscriptionV1SubscriptionLineItemOneTimeRecurrenceDetails extends \Google\Model
{
  protected $servicePeriodType = GoogleCloudPaymentsResellerSubscriptionV1ServicePeriod::class;
  protected $servicePeriodDataType = '';

  
  public function setServicePeriod(GoogleCloudPaymentsResellerSubscriptionV1ServicePeriod $servicePeriod)
  {
    $this->servicePeriod = $servicePeriod;
  }
  
  public function getServicePeriod()
  {
    return $this->servicePeriod;
  }
}


class_alias(GoogleCloudPaymentsResellerSubscriptionV1SubscriptionLineItemOneTimeRecurrenceDetails::class, 'Google_Service_PaymentsResellerSubscription_GoogleCloudPaymentsResellerSubscriptionV1SubscriptionLineItemOneTimeRecurrenceDetails');
