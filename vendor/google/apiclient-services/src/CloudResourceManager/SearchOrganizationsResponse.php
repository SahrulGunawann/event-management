<?php


namespace Google\Service\CloudResourceManager;

class SearchOrganizationsResponse extends \Google\Collection
{
  protected $collection_key = 'organizations';
  
  public $nextPageToken;
  protected $organizationsType = Organization::class;
  protected $organizationsDataType = 'array';

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setOrganizations($organizations)
  {
    $this->organizations = $organizations;
  }
  
  public function getOrganizations()
  {
    return $this->organizations;
  }
}


class_alias(SearchOrganizationsResponse::class, 'Google_Service_CloudResourceManager_SearchOrganizationsResponse');
