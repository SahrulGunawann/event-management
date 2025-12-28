<?php


namespace Google\Service\ServiceNetworking;

class AddRolesResponse extends \Google\Collection
{
  protected $collection_key = 'policyBinding';
  protected $policyBindingType = PolicyBinding::class;
  protected $policyBindingDataType = 'array';

  
  public function setPolicyBinding($policyBinding)
  {
    $this->policyBinding = $policyBinding;
  }
  
  public function getPolicyBinding()
  {
    return $this->policyBinding;
  }
}


class_alias(AddRolesResponse::class, 'Google_Service_ServiceNetworking_AddRolesResponse');
