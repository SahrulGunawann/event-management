<?php


namespace Google\Service\NetworkSecurity;

class ListSecurityProfilesResponse extends \Google\Collection
{
  protected $collection_key = 'securityProfiles';
  
  public $nextPageToken;
  protected $securityProfilesType = SecurityProfile::class;
  protected $securityProfilesDataType = 'array';

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setSecurityProfiles($securityProfiles)
  {
    $this->securityProfiles = $securityProfiles;
  }
  
  public function getSecurityProfiles()
  {
    return $this->securityProfiles;
  }
}


class_alias(ListSecurityProfilesResponse::class, 'Google_Service_NetworkSecurity_ListSecurityProfilesResponse');
