<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1SearchResponseSessionInfo extends \Google\Model
{
  
  public $name;
  
  public $queryId;

  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setQueryId($queryId)
  {
    $this->queryId = $queryId;
  }
  
  public function getQueryId()
  {
    return $this->queryId;
  }
}


class_alias(GoogleCloudDiscoveryengineV1SearchResponseSessionInfo::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1SearchResponseSessionInfo');
