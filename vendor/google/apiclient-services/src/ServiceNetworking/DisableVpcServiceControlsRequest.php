<?php


namespace Google\Service\ServiceNetworking;

class DisableVpcServiceControlsRequest extends \Google\Model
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


class_alias(DisableVpcServiceControlsRequest::class, 'Google_Service_ServiceNetworking_DisableVpcServiceControlsRequest');
