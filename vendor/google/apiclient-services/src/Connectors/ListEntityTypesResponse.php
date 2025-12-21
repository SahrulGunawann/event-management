<?php


namespace Google\Service\Connectors;

class ListEntityTypesResponse extends \Google\Collection
{
  protected $collection_key = 'unsupportedTypeNames';
  
  public $metadata;
  
  public $nextPageToken;
  protected $typesType = EntityType::class;
  protected $typesDataType = 'array';
  
  public $unsupportedTypeNames;

  
  public function setMetadata($metadata)
  {
    $this->metadata = $metadata;
  }
  
  public function getMetadata()
  {
    return $this->metadata;
  }
  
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
  
  public function setUnsupportedTypeNames($unsupportedTypeNames)
  {
    $this->unsupportedTypeNames = $unsupportedTypeNames;
  }
  
  public function getUnsupportedTypeNames()
  {
    return $this->unsupportedTypeNames;
  }
}


class_alias(ListEntityTypesResponse::class, 'Google_Service_Connectors_ListEntityTypesResponse');
