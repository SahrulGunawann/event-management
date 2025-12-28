<?php


namespace Google\Service\Directory\Resource;

use Google\Service\Directory\Schema;
use Google\Service\Directory\Schemas as SchemasModel;


class Schemas extends \Google\Service\Resource
{
  
  public function delete($customerId, $schemaKey, $optParams = [])
  {
    $params = ['customerId' => $customerId, 'schemaKey' => $schemaKey];
    $params = array_merge($params, $optParams);
    return $this->call('delete', [$params]);
  }
  
  public function get($customerId, $schemaKey, $optParams = [])
  {
    $params = ['customerId' => $customerId, 'schemaKey' => $schemaKey];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], Schema::class);
  }
  
  public function insert($customerId, Schema $postBody, $optParams = [])
  {
    $params = ['customerId' => $customerId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('insert', [$params], Schema::class);
  }
  
  public function listSchemas($customerId, $optParams = [])
  {
    $params = ['customerId' => $customerId];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], SchemasModel::class);
  }
  
  public function patch($customerId, $schemaKey, Schema $postBody, $optParams = [])
  {
    $params = ['customerId' => $customerId, 'schemaKey' => $schemaKey, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('patch', [$params], Schema::class);
  }
  
  public function update($customerId, $schemaKey, Schema $postBody, $optParams = [])
  {
    $params = ['customerId' => $customerId, 'schemaKey' => $schemaKey, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('update', [$params], Schema::class);
  }
}


class_alias(Schemas::class, 'Google_Service_Directory_Resource_Schemas');
