<?php


namespace Google\Service\AndroidManagement;

class ListMigrationTokensResponse extends \Google\Collection
{
  protected $collection_key = 'migrationTokens';
  protected $migrationTokensType = MigrationToken::class;
  protected $migrationTokensDataType = 'array';
  
  public $nextPageToken;

  
  public function setMigrationTokens($migrationTokens)
  {
    $this->migrationTokens = $migrationTokens;
  }
  
  public function getMigrationTokens()
  {
    return $this->migrationTokens;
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


class_alias(ListMigrationTokensResponse::class, 'Google_Service_AndroidManagement_ListMigrationTokensResponse');
