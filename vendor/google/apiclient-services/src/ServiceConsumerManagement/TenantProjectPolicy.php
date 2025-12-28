<?php


namespace Google\Service\ServiceConsumerManagement;

class TenantProjectPolicy extends \Google\Collection
{
  protected $collection_key = 'policyBindings';
  protected $policyBindingsType = PolicyBinding::class;
  protected $policyBindingsDataType = 'array';

  
  public function setPolicyBindings($policyBindings)
  {
    $this->policyBindings = $policyBindings;
  }
  
  public function getPolicyBindings()
  {
    return $this->policyBindings;
  }
}


class_alias(TenantProjectPolicy::class, 'Google_Service_ServiceConsumerManagement_TenantProjectPolicy');
