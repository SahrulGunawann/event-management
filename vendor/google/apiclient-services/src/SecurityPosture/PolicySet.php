<?php


namespace Google\Service\SecurityPosture;

class PolicySet extends \Google\Collection
{
  protected $collection_key = 'policies';
  
  public $description;
  protected $policiesType = Policy::class;
  protected $policiesDataType = 'array';
  
  public $policySetId;

  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setPolicies($policies)
  {
    $this->policies = $policies;
  }
  
  public function getPolicies()
  {
    return $this->policies;
  }
  
  public function setPolicySetId($policySetId)
  {
    $this->policySetId = $policySetId;
  }
  
  public function getPolicySetId()
  {
    return $this->policySetId;
  }
}


class_alias(PolicySet::class, 'Google_Service_SecurityPosture_PolicySet');
