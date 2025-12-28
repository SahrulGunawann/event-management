<?php


namespace Google\Service\ShoppingContent;

class ListReturnPolicyOnlineResponse extends \Google\Collection
{
  protected $collection_key = 'returnPolicies';
  protected $returnPoliciesType = ReturnPolicyOnline::class;
  protected $returnPoliciesDataType = 'array';

  
  public function setReturnPolicies($returnPolicies)
  {
    $this->returnPolicies = $returnPolicies;
  }
  
  public function getReturnPolicies()
  {
    return $this->returnPolicies;
  }
}


class_alias(ListReturnPolicyOnlineResponse::class, 'Google_Service_ShoppingContent_ListReturnPolicyOnlineResponse');
