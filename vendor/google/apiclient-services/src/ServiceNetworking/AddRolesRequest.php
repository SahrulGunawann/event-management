<?php


namespace Google\Service\ServiceNetworking;

class AddRolesRequest extends \Google\Collection
{
  protected $collection_key = 'policyBinding';
  
  public $consumerNetwork;
  protected $policyBindingType = PolicyBinding::class;
  protected $policyBindingDataType = 'array';

  
  public function setConsumerNetwork($consumerNetwork)
  {
    $this->consumerNetwork = $consumerNetwork;
  }
  
  public function getConsumerNetwork()
  {
    return $this->consumerNetwork;
  }
  
  public function setPolicyBinding($policyBinding)
  {
    $this->policyBinding = $policyBinding;
  }
  
  public function getPolicyBinding()
  {
    return $this->policyBinding;
  }
}


class_alias(AddRolesRequest::class, 'Google_Service_ServiceNetworking_AddRolesRequest');
