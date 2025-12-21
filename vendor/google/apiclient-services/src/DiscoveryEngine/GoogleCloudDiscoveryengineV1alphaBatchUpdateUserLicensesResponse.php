<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1alphaBatchUpdateUserLicensesResponse extends \Google\Collection
{
  protected $collection_key = 'userLicenses';
  protected $errorSamplesType = GoogleRpcStatus::class;
  protected $errorSamplesDataType = 'array';
  protected $userLicensesType = GoogleCloudDiscoveryengineV1alphaUserLicense::class;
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


class_alias(GoogleCloudDiscoveryengineV1alphaBatchUpdateUserLicensesResponse::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1alphaBatchUpdateUserLicensesResponse');
