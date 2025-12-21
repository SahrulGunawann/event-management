<?php


namespace Google\Service\CloudIAP;

class ListTunnelDestGroupsResponse extends \Google\Collection
{
  protected $collection_key = 'tunnelDestGroups';
  
  public $nextPageToken;
  protected $tunnelDestGroupsType = TunnelDestGroup::class;
  protected $tunnelDestGroupsDataType = 'array';

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setTunnelDestGroups($tunnelDestGroups)
  {
    $this->tunnelDestGroups = $tunnelDestGroups;
  }
  
  public function getTunnelDestGroups()
  {
    return $this->tunnelDestGroups;
  }
}


class_alias(ListTunnelDestGroupsResponse::class, 'Google_Service_CloudIAP_ListTunnelDestGroupsResponse');
