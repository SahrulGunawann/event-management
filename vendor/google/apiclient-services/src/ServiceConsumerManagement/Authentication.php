<?php


namespace Google\Service\ServiceConsumerManagement;

class Authentication extends \Google\Collection
{
  protected $collection_key = 'rules';
  protected $providersType = AuthProvider::class;
  protected $providersDataType = 'array';
  protected $rulesType = AuthenticationRule::class;
  protected $rulesDataType = 'array';

  
  public function setProviders($providers)
  {
    $this->providers = $providers;
  }
  
  public function getProviders()
  {
    return $this->providers;
  }
  
  public function setRules($rules)
  {
    $this->rules = $rules;
  }
  
  public function getRules()
  {
    return $this->rules;
  }
}


class_alias(Authentication::class, 'Google_Service_ServiceConsumerManagement_Authentication');
