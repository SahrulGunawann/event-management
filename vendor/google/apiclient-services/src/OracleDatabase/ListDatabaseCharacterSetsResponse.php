<?php


namespace Google\Service\OracleDatabase;

class ListDatabaseCharacterSetsResponse extends \Google\Collection
{
  protected $collection_key = 'databaseCharacterSets';
  protected $databaseCharacterSetsType = DatabaseCharacterSet::class;
  protected $databaseCharacterSetsDataType = 'array';
  
  public $nextPageToken;

  
  public function setDatabaseCharacterSets($databaseCharacterSets)
  {
    $this->databaseCharacterSets = $databaseCharacterSets;
  }
  
  public function getDatabaseCharacterSets()
  {
    return $this->databaseCharacterSets;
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


class_alias(ListDatabaseCharacterSetsResponse::class, 'Google_Service_OracleDatabase_ListDatabaseCharacterSetsResponse');
