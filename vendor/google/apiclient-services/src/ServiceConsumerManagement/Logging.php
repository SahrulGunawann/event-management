<?php


namespace Google\Service\ServiceConsumerManagement;

class Logging extends \Google\Collection
{
  protected $collection_key = 'producerDestinations';
  protected $consumerDestinationsType = LoggingDestination::class;
  protected $consumerDestinationsDataType = 'array';
  protected $producerDestinationsType = LoggingDestination::class;
  protected $producerDestinationsDataType = 'array';

  
  public function setConsumerDestinations($consumerDestinations)
  {
    $this->consumerDestinations = $consumerDestinations;
  }
  
  public function getConsumerDestinations()
  {
    return $this->consumerDestinations;
  }
  
  public function setProducerDestinations($producerDestinations)
  {
    $this->producerDestinations = $producerDestinations;
  }
  
  public function getProducerDestinations()
  {
    return $this->producerDestinations;
  }
}


class_alias(Logging::class, 'Google_Service_ServiceConsumerManagement_Logging');
