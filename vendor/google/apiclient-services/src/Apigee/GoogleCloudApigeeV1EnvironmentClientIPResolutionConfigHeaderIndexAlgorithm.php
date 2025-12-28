<?php


namespace Google\Service\Apigee;

class GoogleCloudApigeeV1EnvironmentClientIPResolutionConfigHeaderIndexAlgorithm extends \Google\Model
{
  
  public $ipHeaderIndex;
  
  public $ipHeaderName;

  
  public function setIpHeaderIndex($ipHeaderIndex)
  {
    $this->ipHeaderIndex = $ipHeaderIndex;
  }
  
  public function getIpHeaderIndex()
  {
    return $this->ipHeaderIndex;
  }
  
  public function setIpHeaderName($ipHeaderName)
  {
    $this->ipHeaderName = $ipHeaderName;
  }
  
  public function getIpHeaderName()
  {
    return $this->ipHeaderName;
  }
}


class_alias(GoogleCloudApigeeV1EnvironmentClientIPResolutionConfigHeaderIndexAlgorithm::class, 'Google_Service_Apigee_GoogleCloudApigeeV1EnvironmentClientIPResolutionConfigHeaderIndexAlgorithm');
