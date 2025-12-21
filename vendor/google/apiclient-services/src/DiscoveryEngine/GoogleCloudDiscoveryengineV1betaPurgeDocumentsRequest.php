<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1betaPurgeDocumentsRequest extends \Google\Model
{
  
  public $filter;
  
  public $force;

  
  public function setFilter($filter)
  {
    $this->filter = $filter;
  }
  
  public function getFilter()
  {
    return $this->filter;
  }
  
  public function setForce($force)
  {
    $this->force = $force;
  }
  
  public function getForce()
  {
    return $this->force;
  }
}


class_alias(GoogleCloudDiscoveryengineV1betaPurgeDocumentsRequest::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1betaPurgeDocumentsRequest');
