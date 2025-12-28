<?php


namespace Google\Service\CloudSearch\Resource;

use Google\Service\CloudSearch\Operation;
use Google\Service\CloudSearch\Schema;
use Google\Service\CloudSearch\UpdateSchemaRequest;


class IndexingDatasources extends \Google\Service\Resource
{
  
  public function deleteSchema($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('deleteSchema', [$params], Operation::class);
  }
  
  public function getSchema($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('getSchema', [$params], Schema::class);
  }
  
  public function updateSchema($name, UpdateSchemaRequest $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('updateSchema', [$params], Operation::class);
  }
}


class_alias(IndexingDatasources::class, 'Google_Service_CloudSearch_Resource_IndexingDatasources');
