<?php


namespace Google\Service\Testing\Resource;

use Google\Service\Testing\TestEnvironmentCatalog as TestEnvironmentCatalogModel;


class TestEnvironmentCatalog extends \Google\Service\Resource
{
  
  public function get($environmentType, $optParams = [])
  {
    $params = ['environmentType' => $environmentType];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], TestEnvironmentCatalogModel::class);
  }
}


class_alias(TestEnvironmentCatalog::class, 'Google_Service_Testing_Resource_TestEnvironmentCatalog');
