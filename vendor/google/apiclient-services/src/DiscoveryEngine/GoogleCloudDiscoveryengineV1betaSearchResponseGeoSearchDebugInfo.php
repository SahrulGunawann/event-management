<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1betaSearchResponseGeoSearchDebugInfo extends \Google\Model
{
  
  public $errorMessage;
  
  public $originalAddressQuery;

  
  public function setErrorMessage($errorMessage)
  {
    $this->errorMessage = $errorMessage;
  }
  
  public function getErrorMessage()
  {
    return $this->errorMessage;
  }
  
  public function setOriginalAddressQuery($originalAddressQuery)
  {
    $this->originalAddressQuery = $originalAddressQuery;
  }
  
  public function getOriginalAddressQuery()
  {
    return $this->originalAddressQuery;
  }
}


class_alias(GoogleCloudDiscoveryengineV1betaSearchResponseGeoSearchDebugInfo::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1betaSearchResponseGeoSearchDebugInfo');
