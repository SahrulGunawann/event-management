<?php


namespace Google\Service\MigrationCenterAPI\Resource;

use Google\Service\MigrationCenterAPI\AggregateAssetsValuesRequest;
use Google\Service\MigrationCenterAPI\AggregateAssetsValuesResponse;
use Google\Service\MigrationCenterAPI\Asset;
use Google\Service\MigrationCenterAPI\BatchDeleteAssetsRequest;
use Google\Service\MigrationCenterAPI\BatchUpdateAssetsRequest;
use Google\Service\MigrationCenterAPI\BatchUpdateAssetsResponse;
use Google\Service\MigrationCenterAPI\Frames;
use Google\Service\MigrationCenterAPI\ListAssetsResponse;
use Google\Service\MigrationCenterAPI\MigrationcenterEmpty;
use Google\Service\MigrationCenterAPI\ReportAssetFramesResponse;


class ProjectsLocationsAssets extends \Google\Service\Resource
{
  
  public function aggregateValues($parent, AggregateAssetsValuesRequest $postBody, $optParams = [])
  {
    $params = ['parent' => $parent, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('aggregateValues', [$params], AggregateAssetsValuesResponse::class);
  }
  
  public function batchDelete($parent, BatchDeleteAssetsRequest $postBody, $optParams = [])
  {
    $params = ['parent' => $parent, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('batchDelete', [$params], MigrationcenterEmpty::class);
  }
  
  public function batchUpdate($parent, BatchUpdateAssetsRequest $postBody, $optParams = [])
  {
    $params = ['parent' => $parent, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('batchUpdate', [$params], BatchUpdateAssetsResponse::class);
  }
  
  public function delete($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('delete', [$params], MigrationcenterEmpty::class);
  }
  
  public function get($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], Asset::class);
  }
  
  public function listProjectsLocationsAssets($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListAssetsResponse::class);
  }
  
  public function patch($name, Asset $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('patch', [$params], Asset::class);
  }
  
  public function reportAssetFrames($parent, Frames $postBody, $optParams = [])
  {
    $params = ['parent' => $parent, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('reportAssetFrames', [$params], ReportAssetFramesResponse::class);
  }
}


class_alias(ProjectsLocationsAssets::class, 'Google_Service_MigrationCenterAPI_Resource_ProjectsLocationsAssets');
