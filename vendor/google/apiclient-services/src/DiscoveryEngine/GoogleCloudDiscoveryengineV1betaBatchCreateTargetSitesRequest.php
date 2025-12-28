<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1betaBatchCreateTargetSitesRequest extends \Google\Collection
{
  protected $collection_key = 'requests';
  protected $requestsType = GoogleCloudDiscoveryengineV1betaCreateTargetSiteRequest::class;
  protected $requestsDataType = 'array';

  
  public function setRequests($requests)
  {
    $this->requests = $requests;
  }
  
  public function getRequests()
  {
    return $this->requests;
  }
}


class_alias(GoogleCloudDiscoveryengineV1betaBatchCreateTargetSitesRequest::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1betaBatchCreateTargetSitesRequest');
