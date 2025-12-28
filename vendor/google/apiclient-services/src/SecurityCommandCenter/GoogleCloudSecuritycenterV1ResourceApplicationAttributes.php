<?php


namespace Google\Service\SecurityCommandCenter;

class GoogleCloudSecuritycenterV1ResourceApplicationAttributes extends \Google\Collection
{
  protected $collection_key = 'operatorOwners';
  protected $businessOwnersType = GoogleCloudSecuritycenterV1ResourceApplicationAttributesContactInfo::class;
  protected $businessOwnersDataType = 'array';
  protected $criticalityType = GoogleCloudSecuritycenterV1ResourceApplicationAttributesCriticality::class;
  protected $criticalityDataType = '';
  protected $developerOwnersType = GoogleCloudSecuritycenterV1ResourceApplicationAttributesContactInfo::class;
  protected $developerOwnersDataType = 'array';
  protected $environmentType = GoogleCloudSecuritycenterV1ResourceApplicationAttributesEnvironment::class;
  protected $environmentDataType = '';
  protected $operatorOwnersType = GoogleCloudSecuritycenterV1ResourceApplicationAttributesContactInfo::class;
  protected $operatorOwnersDataType = 'array';

  
  public function setBusinessOwners($businessOwners)
  {
    $this->businessOwners = $businessOwners;
  }
  
  public function getBusinessOwners()
  {
    return $this->businessOwners;
  }
  
  public function setCriticality(GoogleCloudSecuritycenterV1ResourceApplicationAttributesCriticality $criticality)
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
  
  public function setEnvironment(GoogleCloudSecuritycenterV1ResourceApplicationAttributesEnvironment $environment)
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


class_alias(GoogleCloudSecuritycenterV1ResourceApplicationAttributes::class, 'Google_Service_SecurityCommandCenter_GoogleCloudSecuritycenterV1ResourceApplicationAttributes');
