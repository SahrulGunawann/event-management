<?php


namespace Google\Service\ServiceNetworking;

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


class_alias(Billing::class, 'Google_Service_ServiceNetworking_Billing');
