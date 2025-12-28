<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1BatchUpdateUserLicensesRequestInlineSource extends \Google\Collection
{
  protected $collection_key = 'userLicenses';
  
  public $updateMask;
  protected $userLicensesType = GoogleCloudDiscoveryengineV1UserLicense::class;
  protected $userLicensesDataType = 'array';

  
  public function setUpdateMask($updateMask)
  {
    $this->updateMask = $updateMask;
  }
  
  public function getUpdateMask()
  {
    return $this->updateMask;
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


class_alias(GoogleCloudDiscoveryengineV1BatchUpdateUserLicensesRequestInlineSource::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1BatchUpdateUserLicensesRequestInlineSource');
