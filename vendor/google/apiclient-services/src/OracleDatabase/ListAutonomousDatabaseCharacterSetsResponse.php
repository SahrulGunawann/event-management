<?php


namespace Google\Service\OracleDatabase;

class ListAutonomousDatabaseCharacterSetsResponse extends \Google\Collection
{
  protected $collection_key = 'autonomousDatabaseCharacterSets';
  protected $autonomousDatabaseCharacterSetsType = AutonomousDatabaseCharacterSet::class;
  protected $autonomousDatabaseCharacterSetsDataType = 'array';
  
  public $nextPageToken;

  
  public function setAutonomousDatabaseCharacterSets($autonomousDatabaseCharacterSets)
  {
    $this->autonomousDatabaseCharacterSets = $autonomousDatabaseCharacterSets;
  }
  
  public function getAutonomousDatabaseCharacterSets()
  {
    return $this->autonomousDatabaseCharacterSets;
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


class_alias(ListAutonomousDatabaseCharacterSetsResponse::class, 'Google_Service_OracleDatabase_ListAutonomousDatabaseCharacterSetsResponse');
