<?php


namespace Google\Service\DataCatalog\Resource;

use Google\Service\DataCatalog\GoogleCloudDatacatalogV1SearchCatalogRequest;
use Google\Service\DataCatalog\GoogleCloudDatacatalogV1SearchCatalogResponse;


class Catalog extends \Google\Service\Resource
{
  
  public function search(GoogleCloudDatacatalogV1SearchCatalogRequest $postBody, $optParams = [])
  {
    $params = ['postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('search', [$params], GoogleCloudDatacatalogV1SearchCatalogResponse::class);
  }
}


class_alias(Catalog::class, 'Google_Service_DataCatalog_Resource_Catalog');
