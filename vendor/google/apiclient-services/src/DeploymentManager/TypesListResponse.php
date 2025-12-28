<?php


namespace Google\Service\DeploymentManager;

class TypesListResponse extends \Google\Collection
{
  protected $collection_key = 'types';
  
  public $nextPageToken;
  protected $typesType = Type::class;
  protected $typesDataType = 'array';

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setTypes($types)
  {
    $this->types = $types;
  }
  
  public function getTypes()
  {
    return $this->types;
  }
}


class_alias(TypesListResponse::class, 'Google_Service_DeploymentManager_TypesListResponse');
