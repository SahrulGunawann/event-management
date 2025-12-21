<?php


namespace Google\Service\BeyondCorp;

class GoogleCloudBeyondcorpSecuritygatewaysV1ApplicationUpstreamExternal extends \Google\Collection
{
  protected $collection_key = 'endpoints';
  protected $endpointsType = GoogleCloudBeyondcorpSecuritygatewaysV1Endpoint::class;
  protected $endpointsDataType = 'array';

  
  public function setEndpoints($endpoints)
  {
    $this->endpoints = $endpoints;
  }
  
  public function getEndpoints()
  {
    return $this->endpoints;
  }
}


class_alias(GoogleCloudBeyondcorpSecuritygatewaysV1ApplicationUpstreamExternal::class, 'Google_Service_BeyondCorp_GoogleCloudBeyondcorpSecuritygatewaysV1ApplicationUpstreamExternal');
