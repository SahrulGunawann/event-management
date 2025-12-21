<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1betaBatchUpdateUserLicensesResponse extends \Google\Collection
{
  protected $collection_key = 'userLicenses';
  protected $errorSamplesType = GoogleRpcStatus::class;
  protected $errorSamplesDataType = 'array';
  protected $userLicensesType = GoogleCloudDiscoveryengineV1betaUserLicense::class;
  protected $userLicensesDataType = 'array';

  
  public function setErrorSamples($errorSamples)
  {
    $this->errorSamples = $errorSamples;
  }
  
  public function getErrorSamples()
  {
    return $this->errorSamples;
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


class_alias(GoogleCloudDiscoveryengineV1betaBatchUpdateUserLicensesResponse::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1betaBatchUpdateUserLicensesResponse');
