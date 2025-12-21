<?php


namespace Google\Service\CloudDataplex;

class GoogleCloudDataplexV1ListEntitiesResponse extends \Google\Collection
{
  protected $collection_key = 'entities';
  protected $entitiesType = GoogleCloudDataplexV1Entity::class;
  protected $entitiesDataType = 'array';
  
  public $nextPageToken;

  
  public function setEntities($entities)
  {
    $this->entities = $entities;
  }
  
  public function getEntities()
  {
    return $this->entities;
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


class_alias(GoogleCloudDataplexV1ListEntitiesResponse::class, 'Google_Service_CloudDataplex_GoogleCloudDataplexV1ListEntitiesResponse');
