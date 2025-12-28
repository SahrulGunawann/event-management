<?php


namespace Google\Service\NetworkSecurity;

class ListMirroringDeploymentGroupsResponse extends \Google\Collection
{
  protected $collection_key = 'mirroringDeploymentGroups';
  protected $mirroringDeploymentGroupsType = MirroringDeploymentGroup::class;
  protected $mirroringDeploymentGroupsDataType = 'array';
  
  public $nextPageToken;

  
  public function setMirroringDeploymentGroups($mirroringDeploymentGroups)
  {
    $this->mirroringDeploymentGroups = $mirroringDeploymentGroups;
  }
  
  public function getMirroringDeploymentGroups()
  {
    return $this->mirroringDeploymentGroups;
  }
  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
}


class_alias(ListMirroringDeploymentGroupsResponse::class, 'Google_Service_NetworkSecurity_ListMirroringDeploymentGroupsResponse');
