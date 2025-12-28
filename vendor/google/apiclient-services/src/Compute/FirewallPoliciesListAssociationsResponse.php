<?php


namespace Google\Service\Compute;

class FirewallPoliciesListAssociationsResponse extends \Google\Collection
{
  protected $collection_key = 'associations';
  protected $associationsType = FirewallPolicyAssociation::class;
  protected $associationsDataType = 'array';
  
  public $kind;

  
  public function setAssociations($associations)
  {
    $this->associations = $associations;
  }
  
  public function getAssociations()
  {
    return $this->associations;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
}


class_alias(FirewallPoliciesListAssociationsResponse::class, 'Google_Service_Compute_FirewallPoliciesListAssociationsResponse');
