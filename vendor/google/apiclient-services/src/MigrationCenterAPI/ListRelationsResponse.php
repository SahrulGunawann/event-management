<?php


namespace Google\Service\MigrationCenterAPI;

class ListRelationsResponse extends \Google\Collection
{
  protected $collection_key = 'relations';
  
  public $nextPageToken;
  protected $relationsType = Relation::class;
  protected $relationsDataType = 'array';

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setRelations($relations)
  {
    $this->relations = $relations;
  }
  
  public function getRelations()
  {
    return $this->relations;
  }
}


class_alias(ListRelationsResponse::class, 'Google_Service_MigrationCenterAPI_ListRelationsResponse');
