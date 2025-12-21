<?php


namespace Google\Service\ServiceConsumerManagement;

class Monitoring extends \Google\Collection
{
  protected $collection_key = 'producerDestinations';
  protected $consumerDestinationsType = MonitoringDestination::class;
  protected $consumerDestinationsDataType = 'array';
  protected $producerDestinationsType = MonitoringDestination::class;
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


class_alias(Monitoring::class, 'Google_Service_ServiceConsumerManagement_Monitoring');
