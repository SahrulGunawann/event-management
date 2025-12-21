<?php


namespace Google\Service\CloudAsset;

class EffectiveIamPolicy extends \Google\Collection
{
  protected $collection_key = 'policies';
  
  public $fullResourceName;
  protected $policiesType = PolicyInfo::class;
  protected $policiesDataType = 'array';

  
  public function setFullResourceName($fullResourceName)
  {
    $this->fullResourceName = $fullResourceName;
  }
  
  public function getFullResourceName()
  {
    return $this->fullResourceName;
  }
  
  public function setPolicies($policies)
  {
    $this->policies = $policies;
  }
  
  public function getPolicies()
  {
    return $this->policies;
  }
}


class_alias(EffectiveIamPolicy::class, 'Google_Service_CloudAsset_EffectiveIamPolicy');
