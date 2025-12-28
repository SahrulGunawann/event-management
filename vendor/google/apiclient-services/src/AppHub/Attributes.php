<?php


namespace Google\Service\AppHub;

class Attributes extends \Google\Collection
{
  protected $collection_key = 'operatorOwners';
  protected $businessOwnersType = ContactInfo::class;
  protected $businessOwnersDataType = 'array';
  protected $criticalityType = Criticality::class;
  protected $criticalityDataType = '';
  protected $developerOwnersType = ContactInfo::class;
  protected $developerOwnersDataType = 'array';
  protected $environmentType = Environment::class;
  protected $environmentDataType = '';
  protected $operatorOwnersType = ContactInfo::class;
  protected $operatorOwnersDataType = 'array';

  
  public function setBusinessOwners($businessOwners)
  {
    $this->businessOwners = $businessOwners;
  }
  
  public function getBusinessOwners()
  {
    return $this->businessOwners;
  }
  
  public function setCriticality(Criticality $criticality)
  {
    $this->criticality = $criticality;
  }
  
  public function getCriticality()
  {
    return $this->criticality;
  }
  
  public function setDeveloperOwners($developerOwners)
  {
    $this->developerOwners = $developerOwners;
  }
  
  public function getDeveloperOwners()
  {
    return $this->developerOwners;
  }
  
  public function setEnvironment(Environment $environment)
  {
    $this->environment = $environment;
  }
  
  public function getEnvironment()
  {
    return $this->environment;
  }
  
  public function setOperatorOwners($operatorOwners)
  {
    $this->operatorOwners = $operatorOwners;
  }
  
  public function getOperatorOwners()
  {
    return $this->operatorOwners;
  }
}


class_alias(Attributes::class, 'Google_Service_AppHub_Attributes');
