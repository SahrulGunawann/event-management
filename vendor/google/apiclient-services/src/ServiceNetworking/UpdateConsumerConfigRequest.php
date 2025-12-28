<?php


namespace Google\Service\ServiceNetworking;

class UpdateConsumerConfigRequest extends \Google\Model
{
  protected $consumerConfigType = ConsumerConfig::class;
  protected $consumerConfigDataType = '';

  
  public function setConsumerConfig(ConsumerConfig $consumerConfig)
  {
    $this->consumerConfig = $consumerConfig;
  }
  
  public function getConsumerConfig()
  {
    return $this->consumerConfig;
  }
}


class_alias(UpdateConsumerConfigRequest::class, 'Google_Service_ServiceNetworking_UpdateConsumerConfigRequest');
