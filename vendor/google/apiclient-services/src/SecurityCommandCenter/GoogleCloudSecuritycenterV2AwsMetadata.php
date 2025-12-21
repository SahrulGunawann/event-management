<?php


namespace Google\Service\SecurityCommandCenter;

class GoogleCloudSecuritycenterV2AwsMetadata extends \Google\Collection
{
  protected $collection_key = 'organizationalUnits';
  protected $accountType = GoogleCloudSecuritycenterV2AwsAccount::class;
  protected $accountDataType = '';
  protected $organizationType = GoogleCloudSecuritycenterV2AwsOrganization::class;
  protected $organizationDataType = '';
  protected $organizationalUnitsType = GoogleCloudSecuritycenterV2AwsOrganizationalUnit::class;
  protected $organizationalUnitsDataType = 'array';

  
  public function setAccount(GoogleCloudSecuritycenterV2AwsAccount $account)
  {
    $this->account = $account;
  }
  
  public function getAccount()
  {
    return $this->account;
  }
  
  public function setOrganization(GoogleCloudSecuritycenterV2AwsOrganization $organization)
  {
    $this->organization = $organization;
  }
  
  public function getOrganization()
  {
    return $this->organization;
  }
  
  public function setOrganizationalUnits($organizationalUnits)
  {
    $this->organizationalUnits = $organizationalUnits;
  }
  
  public function getOrganizationalUnits()
  {
    return $this->organizationalUnits;
  }
}


class_alias(GoogleCloudSecuritycenterV2AwsMetadata::class, 'Google_Service_SecurityCommandCenter_GoogleCloudSecuritycenterV2AwsMetadata');
