<?php


namespace Google\Service\SecurityCommandCenter;

class AwsMetadata extends \Google\Collection
{
  protected $collection_key = 'organizationalUnits';
  protected $accountType = AwsAccount::class;
  protected $accountDataType = '';
  protected $organizationType = AwsOrganization::class;
  protected $organizationDataType = '';
  protected $organizationalUnitsType = AwsOrganizationalUnit::class;
  protected $organizationalUnitsDataType = 'array';

  
  public function setAccount(AwsAccount $account)
  {
    $this->account = $account;
  }
  
  public function getAccount()
  {
    return $this->account;
  }
  
  public function setOrganization(AwsOrganization $organization)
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


class_alias(AwsMetadata::class, 'Google_Service_SecurityCommandCenter_AwsMetadata');
