<?php


namespace Google\Service\ServiceNetworking;

class DeleteConnectionRequest extends \Google\Model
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


class_alias(DeleteConnectionRequest::class, 'Google_Service_ServiceNetworking_DeleteConnectionRequest');
