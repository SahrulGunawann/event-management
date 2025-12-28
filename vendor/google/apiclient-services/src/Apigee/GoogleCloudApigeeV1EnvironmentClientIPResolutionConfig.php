<?php


namespace Google\Service\Apigee;

class GoogleCloudApigeeV1EnvironmentClientIPResolutionConfig extends \Google\Model
{
  protected $headerIndexAlgorithmType = GoogleCloudApigeeV1EnvironmentClientIPResolutionConfigHeaderIndexAlgorithm::class;
  protected $headerIndexAlgorithmDataType = '';

  
  public function setHeaderIndexAlgorithm(GoogleCloudApigeeV1EnvironmentClientIPResolutionConfigHeaderIndexAlgorithm $headerIndexAlgorithm)
  {
    $this->headerIndexAlgorithm = $headerIndexAlgorithm;
  }
  
  public function getHeaderIndexAlgorithm()
  {
    return $this->headerIndexAlgorithm;
  }
}


class_alias(GoogleCloudApigeeV1EnvironmentClientIPResolutionConfig::class, 'Google_Service_Apigee_GoogleCloudApigeeV1EnvironmentClientIPResolutionConfig');
