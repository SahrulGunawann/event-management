<?php


namespace Google\Service\ServiceNetworking;

class EnableVpcServiceControlsRequest extends \Google\Model
{
  
  public $consumerNetwork;

  
  public function setConsumerNetwork($consumerNetwork)
  {
    $this->consumerNetwork = $consumerNetwork;
  }
  
  public function getConsumerNetwork()
  {
    return $this->consumerNetwork;
  }
}


class_alias(EnableVpcServiceControlsRequest::class, 'Google_Service_ServiceNetworking_EnableVpcServiceControlsRequest');
