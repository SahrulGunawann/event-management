<?php


namespace Google\Service\Backupdr;

class ListManagementServersResponse extends \Google\Collection
{
  protected $collection_key = 'unreachable';
  protected $managementServersType = ManagementServer::class;
  protected $managementServersDataType = 'array';
  
  public $nextPageToken;
  
  public $unreachable;

  
  public function setManagementServers($managementServers)
  {
    $this->managementServers = $managementServers;
  }
  
  public function getManagementServers()
  {
    return $this->managementServers;
  }
  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setUnreachable($unreachable)
  {
    $this->unreachable = $unreachable;
  }
  
  public function getUnreachable()
  {
    return $this->unreachable;
  }
}


class_alias(ListManagementServersResponse::class, 'Google_Service_Backupdr_ListManagementServersResponse');
