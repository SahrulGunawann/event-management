<?php


namespace Google\Service\DatabaseMigrationService;

class DescribeDatabaseEntitiesResponse extends \Google\Collection
{
  protected $collection_key = 'databaseEntities';
  protected $databaseEntitiesType = DatabaseEntity::class;
  protected $databaseEntitiesDataType = 'array';
  
  public $nextPageToken;

  
  public function setDatabaseEntities($databaseEntities)
  {
    $this->databaseEntities = $databaseEntities;
  }
  
  public function getDatabaseEntities()
  {
    return $this->databaseEntities;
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


class_alias(DescribeDatabaseEntitiesResponse::class, 'Google_Service_DatabaseMigrationService_DescribeDatabaseEntitiesResponse');
