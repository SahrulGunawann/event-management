<?php


namespace Google\Service\NetworkSecurity;

class ListSecurityProfileGroupsResponse extends \Google\Collection
{
  protected $collection_key = 'securityProfileGroups';
  
  public $nextPageToken;
  protected $securityProfileGroupsType = SecurityProfileGroup::class;
  protected $securityProfileGroupsDataType = 'array';

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setSecurityProfileGroups($securityProfileGroups)
  {
    $this->securityProfileGroups = $securityProfileGroups;
  }
  
  public function getSecurityProfileGroups()
  {
    return $this->securityProfileGroups;
  }
}


class_alias(ListSecurityProfileGroupsResponse::class, 'Google_Service_NetworkSecurity_ListSecurityProfileGroupsResponse');
