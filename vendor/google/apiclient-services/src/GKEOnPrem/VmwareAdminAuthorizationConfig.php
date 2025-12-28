<?php


namespace Google\Service\GKEOnPrem;

class VmwareAdminAuthorizationConfig extends \Google\Collection
{
  protected $collection_key = 'viewerUsers';
  protected $viewerUsersType = ClusterUser::class;
  protected $viewerUsersDataType = 'array';

  
  public function setViewerUsers($viewerUsers)
  {
    $this->viewerUsers = $viewerUsers;
  }
  
  public function getViewerUsers()
  {
    return $this->viewerUsers;
  }
}


class_alias(VmwareAdminAuthorizationConfig::class, 'Google_Service_GKEOnPrem_VmwareAdminAuthorizationConfig');
