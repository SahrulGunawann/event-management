<?php


namespace Google\Service\Spanner;

class ListDatabaseRolesResponse extends \Google\Collection
{
  protected $collection_key = 'databaseRoles';
  protected $databaseRolesType = DatabaseRole::class;
  protected $databaseRolesDataType = 'array';
  
  public $nextPageToken;

  
  public function setDatabaseRoles($databaseRoles)
  {
    $this->databaseRoles = $databaseRoles;
  }
  
  public function getDatabaseRoles()
  {
    return $this->databaseRoles;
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


class_alias(ListDatabaseRolesResponse::class, 'Google_Service_Spanner_ListDatabaseRolesResponse');
