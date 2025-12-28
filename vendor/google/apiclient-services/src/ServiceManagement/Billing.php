<?php


namespace Google\Service\ServiceManagement;

class Billing extends \Google\Collection
{
  protected $collection_key = 'consumerDestinations';
  protected $consumerDestinationsType = BillingDestination::class;
  protected $consumerDestinationsDataType = 'array';

  
  public function setConsumerDestinations($consumerDestinations)
  {
    $this->consumerDestinations = $consumerDestinations;
  }
  
  public function getConsumerDestinations()
  {
    return $this->consumerDestinations;
  }
}


class_alias(Billing::class, 'Google_Service_ServiceManagement_Billing');
