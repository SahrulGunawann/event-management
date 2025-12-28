<?php


namespace Google\Service\Firestore;

class GoogleFirestoreAdminV1ListDatabasesResponse extends \Google\Collection
{
  protected $collection_key = 'unreachable';
  protected $databasesType = GoogleFirestoreAdminV1Database::class;
  protected $databasesDataType = 'array';
  
  public $unreachable;

  
  public function setDatabases($databases)
  {
    $this->databases = $databases;
  }
  
  public function getDatabases()
  {
    return $this->databases;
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


class_alias(GoogleFirestoreAdminV1ListDatabasesResponse::class, 'Google_Service_Firestore_GoogleFirestoreAdminV1ListDatabasesResponse');
