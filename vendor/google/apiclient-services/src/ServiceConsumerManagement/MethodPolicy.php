<?php


namespace Google\Service\ServiceConsumerManagement;

class MethodPolicy extends \Google\Collection
{
  protected $collection_key = 'requestPolicies';
  protected $requestPoliciesType = FieldPolicy::class;
  protected $requestPoliciesDataType = 'array';
  
  public $selector;

  
  public function setRequestPolicies($requestPolicies)
  {
    $this->requestPolicies = $requestPolicies;
  }
  
  public function getRequestPolicies()
  {
    return $this->requestPolicies;
  }
  
  public function setSelector($selector)
  {
    $this->selector = $selector;
  }
  
  public function getSelector()
  {
    return $this->selector;
  }
}


class_alias(MethodPolicy::class, 'Google_Service_ServiceConsumerManagement_MethodPolicy');
