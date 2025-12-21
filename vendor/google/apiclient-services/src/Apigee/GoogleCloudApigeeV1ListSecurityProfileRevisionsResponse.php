<?php


namespace Google\Service\Apigee;

class GoogleCloudApigeeV1ListSecurityProfileRevisionsResponse extends \Google\Collection
{
  protected $collection_key = 'securityProfiles';
  
  public $nextPageToken;
  protected $securityProfilesType = GoogleCloudApigeeV1SecurityProfile::class;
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


class_alias(GoogleCloudApigeeV1ListSecurityProfileRevisionsResponse::class, 'Google_Service_Apigee_GoogleCloudApigeeV1ListSecurityProfileRevisionsResponse');
