<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1ListUserLicensesResponse extends \Google\Collection
{
  protected $collection_key = 'userLicenses';
  
  public $nextPageToken;
  protected $userLicensesType = GoogleCloudDiscoveryengineV1UserLicense::class;
  protected $userLicensesDataType = 'array';

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setUserLicenses($userLicenses)
  {
    $this->userLicenses = $userLicenses;
  }
  
  public function getUserLicenses()
  {
    return $this->userLicenses;
  }
}


class_alias(GoogleCloudDiscoveryengineV1ListUserLicensesResponse::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1ListUserLicensesResponse');
