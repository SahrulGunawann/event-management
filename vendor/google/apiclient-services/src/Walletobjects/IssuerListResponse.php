<?php


namespace Google\Service\Walletobjects;

class IssuerListResponse extends \Google\Collection
{
  protected $collection_key = 'resources';
  protected $resourcesType = Issuer::class;
  protected $resourcesDataType = 'array';

  
  public function setResources($resources)
  {
    $this->resources = $resources;
  }
  
  public function getResources()
  {
    return $this->resources;
  }
}


class_alias(IssuerListResponse::class, 'Google_Service_Walletobjects_IssuerListResponse');
