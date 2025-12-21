<?php


namespace Google\Service\Backupdr\Resource;

use Google\Service\Backupdr\AbandonBackupRequest;
use Google\Service\Backupdr\DataSource;
use Google\Service\Backupdr\FetchAccessTokenRequest;
use Google\Service\Backupdr\FetchAccessTokenResponse;
use Google\Service\Backupdr\FinalizeBackupRequest;
use Google\Service\Backupdr\InitiateBackupRequest;
use Google\Service\Backupdr\InitiateBackupResponse;
use Google\Service\Backupdr\ListDataSourcesResponse;
use Google\Service\Backupdr\Operation;
use Google\Service\Backupdr\RemoveDataSourceRequest;
use Google\Service\Backupdr\SetInternalStatusRequest;


class ProjectsLocationsBackupVaultsDataSources extends \Google\Service\Resource
{
  
  public function abandonBackup($dataSource, AbandonBackupRequest $postBody, $optParams = [])
  {
    $params = ['dataSource' => $dataSource, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('abandonBackup', [$params], Operation::class);
  }
  
  public function fetchAccessToken($name, FetchAccessTokenRequest $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('fetchAccessToken', [$params], FetchAccessTokenResponse::class);
  }
  
  public function finalizeBackup($dataSource, FinalizeBackupRequest $postBody, $optParams = [])
  {
    $params = ['dataSource' => $dataSource, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('finalizeBackup', [$params], Operation::class);
  }
  
  public function get($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], DataSource::class);
  }
  
  public function initiateBackup($dataSource, InitiateBackupRequest $postBody, $optParams = [])
  {
    $params = ['dataSource' => $dataSource, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('initiateBackup', [$params], InitiateBackupResponse::class);
  }
  
  public function listProjectsLocationsBackupVaultsDataSources($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListDataSourcesResponse::class);
  }
  
  public function patch($name, DataSource $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('patch', [$params], Operation::class);
  }
  
  public function remove($name, RemoveDataSourceRequest $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('remove', [$params], Operation::class);
  }
  
  public function setInternalStatus($dataSource, SetInternalStatusRequest $postBody, $optParams = [])
  {
    $params = ['dataSource' => $dataSource, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('setInternalStatus', [$params], Operation::class);
  }
}


class_alias(ProjectsLocationsBackupVaultsDataSources::class, 'Google_Service_Backupdr_Resource_ProjectsLocationsBackupVaultsDataSources');
