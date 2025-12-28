<?php


namespace Google\Service\Firestore\Resource;

use Google\Service\Firestore\FirestoreEmpty;
use Google\Service\Firestore\GoogleFirestoreAdminV1DisableUserCredsRequest;
use Google\Service\Firestore\GoogleFirestoreAdminV1EnableUserCredsRequest;
use Google\Service\Firestore\GoogleFirestoreAdminV1ListUserCredsResponse;
use Google\Service\Firestore\GoogleFirestoreAdminV1ResetUserPasswordRequest;
use Google\Service\Firestore\GoogleFirestoreAdminV1UserCreds;


class ProjectsDatabasesUserCreds extends \Google\Service\Resource
{
  
  public function create($parent, GoogleFirestoreAdminV1UserCreds $postBody, $optParams = [])
  {
    $params = ['parent' => $parent, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('create', [$params], GoogleFirestoreAdminV1UserCreds::class);
  }
  
  public function delete($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('delete', [$params], FirestoreEmpty::class);
  }
  
  public function disable($name, GoogleFirestoreAdminV1DisableUserCredsRequest $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('disable', [$params], GoogleFirestoreAdminV1UserCreds::class);
  }
  
  public function enable($name, GoogleFirestoreAdminV1EnableUserCredsRequest $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('enable', [$params], GoogleFirestoreAdminV1UserCreds::class);
  }
  
  public function get($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], GoogleFirestoreAdminV1UserCreds::class);
  }
  
  public function listProjectsDatabasesUserCreds($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], GoogleFirestoreAdminV1ListUserCredsResponse::class);
  }
  
  public function resetPassword($name, GoogleFirestoreAdminV1ResetUserPasswordRequest $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('resetPassword', [$params], GoogleFirestoreAdminV1UserCreds::class);
  }
}


class_alias(ProjectsDatabasesUserCreds::class, 'Google_Service_Firestore_Resource_ProjectsDatabasesUserCreds');
