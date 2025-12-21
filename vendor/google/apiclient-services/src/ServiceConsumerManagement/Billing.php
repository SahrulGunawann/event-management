<?php


namespace Google\Service\ServiceConsumerManagement;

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


class_alias(Billing::class, 'Google_Service_ServiceConsumerManagement_Billing');
