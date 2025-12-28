<?php


namespace Google\Service\Area120Tables\Resource;

use Google\Service\Area120Tables\ListTablesResponse;
use Google\Service\Area120Tables\Table;


class Tables extends \Google\Service\Resource
{
  
  public function get($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], Table::class);
  }
  
  public function listTables($optParams = [])
  {
    $params = [];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListTablesResponse::class);
  }
}


class_alias(Tables::class, 'Google_Service_Area120Tables_Resource_Tables');
