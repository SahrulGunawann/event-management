<?php


namespace Google\Service\Area120Tables\Resource;

use Google\Service\Area120Tables\Area120tablesEmpty;
use Google\Service\Area120Tables\BatchCreateRowsRequest;
use Google\Service\Area120Tables\BatchCreateRowsResponse;
use Google\Service\Area120Tables\BatchDeleteRowsRequest;
use Google\Service\Area120Tables\BatchUpdateRowsRequest;
use Google\Service\Area120Tables\BatchUpdateRowsResponse;
use Google\Service\Area120Tables\ListRowsResponse;
use Google\Service\Area120Tables\Row;


class TablesRows extends \Google\Service\Resource
{
  
  public function batchCreate($parent, BatchCreateRowsRequest $postBody, $optParams = [])
  {
    $params = ['parent' => $parent, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('batchCreate', [$params], BatchCreateRowsResponse::class);
  }
  
  public function batchDelete($parent, BatchDeleteRowsRequest $postBody, $optParams = [])
  {
    $params = ['parent' => $parent, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('batchDelete', [$params], Area120tablesEmpty::class);
  }
  
  public function batchUpdate($parent, BatchUpdateRowsRequest $postBody, $optParams = [])
  {
    $params = ['parent' => $parent, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('batchUpdate', [$params], BatchUpdateRowsResponse::class);
  }
  
  public function create($parent, Row $postBody, $optParams = [])
  {
    $params = ['parent' => $parent, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('create', [$params], Row::class);
  }
  
  public function delete($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('delete', [$params], Area120tablesEmpty::class);
  }
  
  public function get($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], Row::class);
  }
  
  public function listTablesRows($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListRowsResponse::class);
  }
  
  public function patch($name, Row $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('patch', [$params], Row::class);
  }
}


class_alias(TablesRows::class, 'Google_Service_Area120Tables_Resource_TablesRows');
