<?php


namespace Google\Service\SecurityCommandCenter;

class GoogleCloudSecuritycenterV2IssueResourceApplicationAttributes extends \Google\Collection
{
  protected $collection_key = 'operatorOwners';
  protected $businessOwnersType = GoogleCloudSecuritycenterV2IssueResourceApplicationAttributesContactInfo::class;
  protected $businessOwnersDataType = 'array';
  protected $criticalityType = GoogleCloudSecuritycenterV2IssueResourceApplicationAttributesCriticality::class;
  protected $criticalityDataType = '';
  protected $developerOwnersType = GoogleCloudSecuritycenterV2IssueResourceApplicationAttributesContactInfo::class;
  protected $developerOwnersDataType = 'array';
  protected $environmentType = GoogleCloudSecuritycenterV2IssueResourceApplicationAttributesEnvironment::class;
  protected $environmentDataType = '';
  protected $operatorOwnersType = GoogleCloudSecuritycenterV2IssueResourceApplicationAttributesContactInfo::class;
  protected $operatorOwnersDataType = 'array';

  
  public function setBusinessOwners($businessOwners)
  {
    $this->businessOwners = $businessOwners;
  }
  
  public function getBusinessOwners()
  {
    return $this->businessOwners;
  }
  
  public function setCriticality(GoogleCloudSecuritycenterV2IssueResourceApplicationAttributesCriticality $criticality)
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
  
  public function setEnvironment(GoogleCloudSecuritycenterV2IssueResourceApplicationAttributesEnvironment $environment)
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


class_alias(GoogleCloudSecuritycenterV2IssueResourceApplicationAttributes::class, 'Google_Service_SecurityCommandCenter_GoogleCloudSecuritycenterV2IssueResourceApplicationAttributes');
