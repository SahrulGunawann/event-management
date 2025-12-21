<?php


namespace Google\Service\Apigee;

class GoogleCloudApigeeV1EnvironmentConfigClientIPResolutionConfig extends \Google\Model
{
  protected $headerIndexAlgorithmType = GoogleCloudApigeeV1EnvironmentConfigClientIPResolutionConfigHeaderIndexAlgorithm::class;
  protected $headerIndexAlgorithmDataType = '';

  
  public function setHeaderIndexAlgorithm(GoogleCloudApigeeV1EnvironmentConfigClientIPResolutionConfigHeaderIndexAlgorithm $headerIndexAlgorithm)
  {
    $this->headerIndexAlgorithm = $headerIndexAlgorithm;
  }
  
  public function getHeaderIndexAlgorithm()
  {
    return $this->headerIndexAlgorithm;
  }
}


class_alias(GoogleCloudApigeeV1EnvironmentConfigClientIPResolutionConfig::class, 'Google_Service_Apigee_GoogleCloudApigeeV1EnvironmentConfigClientIPResolutionConfig');
