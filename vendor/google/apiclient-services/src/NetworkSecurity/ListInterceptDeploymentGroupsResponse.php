<?php


namespace Google\Service\NetworkSecurity;

class ListInterceptDeploymentGroupsResponse extends \Google\Collection
{
  protected $collection_key = 'interceptDeploymentGroups';
  protected $interceptDeploymentGroupsType = InterceptDeploymentGroup::class;
  protected $interceptDeploymentGroupsDataType = 'array';
  
  public $nextPageToken;

  
  public function setInterceptDeploymentGroups($interceptDeploymentGroups)
  {
    $this->interceptDeploymentGroups = $interceptDeploymentGroups;
  }
  
  public function getInterceptDeploymentGroups()
  {
    return $this->interceptDeploymentGroups;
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


class_alias(ListInterceptDeploymentGroupsResponse::class, 'Google_Service_NetworkSecurity_ListInterceptDeploymentGroupsResponse');
