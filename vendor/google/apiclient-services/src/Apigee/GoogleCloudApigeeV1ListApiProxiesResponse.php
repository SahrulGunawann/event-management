<?php


namespace Google\Service\Apigee;

class GoogleCloudApigeeV1ListApiProxiesResponse extends \Google\Collection
{
  protected $collection_key = 'proxies';
  protected $proxiesType = GoogleCloudApigeeV1ApiProxy::class;
  protected $proxiesDataType = 'array';

  
  public function setProxies($proxies)
  {
    $this->proxies = $proxies;
  }
  
  public function getProxies()
  {
    return $this->proxies;
  }
}


class_alias(GoogleCloudApigeeV1ListApiProxiesResponse::class, 'Google_Service_Apigee_GoogleCloudApigeeV1ListApiProxiesResponse');
