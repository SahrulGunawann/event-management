<?php


namespace Google\Service\DataCatalog\Resource;

use Google\Service\DataCatalog\GoogleCloudDatacatalogV1Entry;


class Entries extends \Google\Service\Resource
{
  
  public function lookup($optParams = [])
  {
    $params = [];
    $params = array_merge($params, $optParams);
    return $this->call('lookup', [$params], GoogleCloudDatacatalogV1Entry::class);
  }
}


class_alias(Entries::class, 'Google_Service_DataCatalog_Resource_Entries');
