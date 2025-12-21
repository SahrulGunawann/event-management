<?php


namespace Google\Service\Apigee;

class GoogleCloudApigeeV1ListSecurityProfilesV2Response extends \Google\Collection
{
  protected $collection_key = 'securityProfilesV2';
  
  public $nextPageToken;
  protected $securityProfilesV2Type = GoogleCloudApigeeV1SecurityProfileV2::class;
  protected $securityProfilesV2DataType = 'array';

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setSecurityProfilesV2($securityProfilesV2)
  {
    $this->securityProfilesV2 = $securityProfilesV2;
  }
  
  public function getSecurityProfilesV2()
  {
    return $this->securityProfilesV2;
  }
}


class_alias(GoogleCloudApigeeV1ListSecurityProfilesV2Response::class, 'Google_Service_Apigee_GoogleCloudApigeeV1ListSecurityProfilesV2Response');
