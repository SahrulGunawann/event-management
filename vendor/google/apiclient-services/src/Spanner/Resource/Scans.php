<?php


namespace Google\Service\Spanner\Resource;

use Google\Service\Spanner\ListScansResponse;


class Scans extends \Google\Service\Resource
{
  
  public function listScans($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListScansResponse::class);
  }
}


class_alias(Scans::class, 'Google_Service_Spanner_Resource_Scans');
