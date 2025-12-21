<?php


namespace Google\Service\FirebaseManagement\Resource;

use Google\Service\FirebaseManagement\FirebaseEmpty;
use Google\Service\FirebaseManagement\ListShaCertificatesResponse;
use Google\Service\FirebaseManagement\ShaCertificate;


class ProjectsAndroidAppsSha extends \Google\Service\Resource
{
  
  public function create($parent, ShaCertificate $postBody, $optParams = [])
  {
    $params = ['parent' => $parent, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('create', [$params], ShaCertificate::class);
  }
  
  public function delete($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('delete', [$params], FirebaseEmpty::class);
  }
  
  public function listProjectsAndroidAppsSha($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListShaCertificatesResponse::class);
  }
}


class_alias(ProjectsAndroidAppsSha::class, 'Google_Service_FirebaseManagement_Resource_ProjectsAndroidAppsSha');
