<?php


namespace Google\Service\Storage\Resource;

use Google\Service\Storage\ManagedFolder;
use Google\Service\Storage\ManagedFolders as ManagedFoldersModel;
use Google\Service\Storage\Policy;
use Google\Service\Storage\TestIamPermissionsResponse;


class ManagedFolders extends \Google\Service\Resource
{
  
  public function delete($bucket, $managedFolder, $optParams = [])
  {
    $params = ['bucket' => $bucket, 'managedFolder' => $managedFolder];
    $params = array_merge($params, $optParams);
    return $this->call('delete', [$params]);
  }
  
  public function get($bucket, $managedFolder, $optParams = [])
  {
    $params = ['bucket' => $bucket, 'managedFolder' => $managedFolder];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], ManagedFolder::class);
  }
  
  public function getIamPolicy($bucket, $managedFolder, $optParams = [])
  {
    $params = ['bucket' => $bucket, 'managedFolder' => $managedFolder];
    $params = array_merge($params, $optParams);
    return $this->call('getIamPolicy', [$params], Policy::class);
  }
  
  public function insert($bucket, ManagedFolder $postBody, $optParams = [])
  {
    $params = ['bucket' => $bucket, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('insert', [$params], ManagedFolder::class);
  }
  
  public function listManagedFolders($bucket, $optParams = [])
  {
    $params = ['bucket' => $bucket];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ManagedFoldersModel::class);
  }
  
  public function setIamPolicy($bucket, $managedFolder, Policy $postBody, $optParams = [])
  {
    $params = ['bucket' => $bucket, 'managedFolder' => $managedFolder, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('setIamPolicy', [$params], Policy::class);
  }
  
  public function testIamPermissions($bucket, $managedFolder, $permissions, $optParams = [])
  {
    $params = ['bucket' => $bucket, 'managedFolder' => $managedFolder, 'permissions' => $permissions];
    $params = array_merge($params, $optParams);
    return $this->call('testIamPermissions', [$params], TestIamPermissionsResponse::class);
  }
}


class_alias(ManagedFolders::class, 'Google_Service_Storage_Resource_ManagedFolders');
