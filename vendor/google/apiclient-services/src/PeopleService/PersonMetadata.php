<?php


namespace Google\Service\PeopleService;

class PersonMetadata extends \Google\Collection
{
  
  public const OBJECT_TYPE_OBJECT_TYPE_UNSPECIFIED = 'OBJECT_TYPE_UNSPECIFIED';
  
  public const OBJECT_TYPE_PERSON = 'PERSON';
  
  public const OBJECT_TYPE_PAGE = 'PAGE';
  protected $collection_key = 'sources';
  
  public $deleted;
  
  public $linkedPeopleResourceNames;
  
  public $objectType;
  
  public $previousResourceNames;
  protected $sourcesType = Source::class;
  protected $sourcesDataType = 'array';

  
  public function setDeleted($deleted)
  {
    $this->deleted = $deleted;
  }
  
  public function getDeleted()
  {
    return $this->deleted;
  }
  
  public function setLinkedPeopleResourceNames($linkedPeopleResourceNames)
  {
    $this->linkedPeopleResourceNames = $linkedPeopleResourceNames;
  }
  
  public function getLinkedPeopleResourceNames()
  {
    return $this->linkedPeopleResourceNames;
  }
  
  public function setObjectType($objectType)
  {
    $this->objectType = $objectType;
  }
  
  public function getObjectType()
  {
    return $this->objectType;
  }
  
  public function setPreviousResourceNames($previousResourceNames)
  {
    $this->previousResourceNames = $previousResourceNames;
  }
  
  public function getPreviousResourceNames()
  {
    return $this->previousResourceNames;
  }
  
  public function setSources($sources)
  {
    $this->sources = $sources;
  }
  
  public function getSources()
  {
    return $this->sources;
  }
}


class_alias(PersonMetadata::class, 'Google_Service_PeopleService_PersonMetadata');
