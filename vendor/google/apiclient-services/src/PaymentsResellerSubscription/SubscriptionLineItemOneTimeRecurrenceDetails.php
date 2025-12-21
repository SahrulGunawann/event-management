<?php


namespace Google\Service\PaymentsResellerSubscription;

class SubscriptionLineItemOneTimeRecurrenceDetails extends \Google\Model
{
  protected $servicePeriodType = ServicePeriod::class;
  protected $servicePeriodDataType = '';

  
  public function setServicePeriod(ServicePeriod $servicePeriod)
  {
    $this->servicePeriod = $servicePeriod;
  }
  
  public function getServicePeriod()
  {
    return $this->servicePeriod;
  }
}


class_alias(SubscriptionLineItemOneTimeRecurrenceDetails::class, 'Google_Service_PaymentsResellerSubscription_SubscriptionLineItemOneTimeRecurrenceDetails');
