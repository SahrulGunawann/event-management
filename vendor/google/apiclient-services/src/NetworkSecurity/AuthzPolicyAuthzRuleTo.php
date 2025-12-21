<?php


namespace Google\Service\NetworkSecurity;

class AuthzPolicyAuthzRuleTo extends \Google\Collection
{
  protected $collection_key = 'operations';
  protected $notOperationsType = AuthzPolicyAuthzRuleToRequestOperation::class;
  protected $notOperationsDataType = 'array';
  protected $operationsType = AuthzPolicyAuthzRuleToRequestOperation::class;
  protected $operationsDataType = 'array';

  
  public function setNotOperations($notOperations)
  {
    $this->notOperations = $notOperations;
  }
  
  public function getNotOperations()
  {
    return $this->notOperations;
  }
  
  public function setOperations($operations)
  {
    $this->operations = $operations;
  }
  
  public function getOperations()
  {
    return $this->operations;
  }
}


class_alias(AuthzPolicyAuthzRuleTo::class, 'Google_Service_NetworkSecurity_AuthzPolicyAuthzRuleTo');
