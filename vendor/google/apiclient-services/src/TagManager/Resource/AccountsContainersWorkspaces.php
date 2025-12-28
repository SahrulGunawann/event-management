<?php


namespace Google\Service\TagManager\Resource;

use Google\Service\TagManager\BulkUpdateWorkspaceResponse;
use Google\Service\TagManager\CreateContainerVersionRequestVersionOptions;
use Google\Service\TagManager\CreateContainerVersionResponse;
use Google\Service\TagManager\Entity;
use Google\Service\TagManager\GetWorkspaceStatusResponse;
use Google\Service\TagManager\ListWorkspacesResponse;
use Google\Service\TagManager\ProposedChange;
use Google\Service\TagManager\QuickPreviewResponse;
use Google\Service\TagManager\SyncWorkspaceResponse;
use Google\Service\TagManager\Workspace;


class AccountsContainersWorkspaces extends \Google\Service\Resource
{
  
  public function bulk_update($path, ProposedChange $postBody, $optParams = [])
  {
    $params = ['path' => $path, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('bulk_update', [$params], BulkUpdateWorkspaceResponse::class);
  }
  
  public function create($parent, Workspace $postBody, $optParams = [])
  {
    $params = ['parent' => $parent, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('create', [$params], Workspace::class);
  }
  
  public function create_version($path, CreateContainerVersionRequestVersionOptions $postBody, $optParams = [])
  {
    $params = ['path' => $path, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('create_version', [$params], CreateContainerVersionResponse::class);
  }
  
  public function delete($path, $optParams = [])
  {
    $params = ['path' => $path];
    $params = array_merge($params, $optParams);
    return $this->call('delete', [$params]);
  }
  
  public function get($path, $optParams = [])
  {
    $params = ['path' => $path];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], Workspace::class);
  }
  
  public function getStatus($path, $optParams = [])
  {
    $params = ['path' => $path];
    $params = array_merge($params, $optParams);
    return $this->call('getStatus', [$params], GetWorkspaceStatusResponse::class);
  }
  
  public function listAccountsContainersWorkspaces($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListWorkspacesResponse::class);
  }
  
  public function quick_preview($path, $optParams = [])
  {
    $params = ['path' => $path];
    $params = array_merge($params, $optParams);
    return $this->call('quick_preview', [$params], QuickPreviewResponse::class);
  }
  
  public function resolve_conflict($path, Entity $postBody, $optParams = [])
  {
    $params = ['path' => $path, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('resolve_conflict', [$params]);
  }
  
  public function sync($path, $optParams = [])
  {
    $params = ['path' => $path];
    $params = array_merge($params, $optParams);
    return $this->call('sync', [$params], SyncWorkspaceResponse::class);
  }
  
  public function update($path, Workspace $postBody, $optParams = [])
  {
    $params = ['path' => $path, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('update', [$params], Workspace::class);
  }
}


class_alias(AccountsContainersWorkspaces::class, 'Google_Service_TagManager_Resource_AccountsContainersWorkspaces');
