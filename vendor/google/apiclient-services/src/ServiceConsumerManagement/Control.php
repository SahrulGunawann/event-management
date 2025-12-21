<?php


namespace Google\Service\ServiceConsumerManagement;

class Control extends \Google\Collection
{
  protected $collection_key = 'methodPolicies';
  
  public $environment;
  protected $methodPoliciesType = MethodPolicy::class;
  protected $methodPoliciesDataType = 'array';

  
  public function setEnvironment($environment)
  {
    $this->environment = $environment;
  }
  
  public function getEnvironment()
  {
    return $this->environment;
  }
  
  public function setMethodPolicies($methodPolicies)
  {
    $this->methodPolicies = $methodPolicies;
  }
  
  public function getMethodPolicies()
  {
    return $this->methodPolicies;
  }
}


class_alias(Control::class, 'Google_Service_ServiceConsumerManagement_Control');
