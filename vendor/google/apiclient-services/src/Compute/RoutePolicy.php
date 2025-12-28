<?php


namespace Google\Service\Compute;

class RoutePolicy extends \Google\Collection
{
  
  public const TYPE_ROUTE_POLICY_TYPE_EXPORT = 'ROUTE_POLICY_TYPE_EXPORT';
  
  public const TYPE_ROUTE_POLICY_TYPE_IMPORT = 'ROUTE_POLICY_TYPE_IMPORT';
  protected $collection_key = 'terms';
  
  public $description;
  
  public $fingerprint;
  
  public $name;
  protected $termsType = RoutePolicyPolicyTerm::class;
  protected $termsDataType = 'array';
  
  public $type;

  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setFingerprint($fingerprint)
  {
    $this->fingerprint = $fingerprint;
  }
  
  public function getFingerprint()
  {
    return $this->fingerprint;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setTerms($terms)
  {
    $this->terms = $terms;
  }
  
  public function getTerms()
  {
    return $this->terms;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
}


class_alias(RoutePolicy::class, 'Google_Service_Compute_RoutePolicy');
