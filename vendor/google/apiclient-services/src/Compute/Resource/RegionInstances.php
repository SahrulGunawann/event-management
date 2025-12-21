<?php


namespace Google\Service\Compute\Resource;

use Google\Service\Compute\BulkInsertInstanceResource;
use Google\Service\Compute\Operation;


class RegionInstances extends \Google\Service\Resource
{
  
  public function bulkInsert($project, $region, BulkInsertInstanceResource $postBody, $optParams = [])
  {
    $params = ['project' => $project, 'region' => $region, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('bulkInsert', [$params], Operation::class);
  }
}


class_alias(RegionInstances::class, 'Google_Service_Compute_Resource_RegionInstances');
