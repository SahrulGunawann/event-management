<?php


namespace Google\Service\PeopleService;

class ListDirectoryPeopleResponse extends \Google\Collection
{
  protected $collection_key = 'people';
  
  public $nextPageToken;
  
  public $nextSyncToken;
  protected $peopleType = Person::class;
  protected $peopleDataType = 'array';

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setNextSyncToken($nextSyncToken)
  {
    $this->nextSyncToken = $nextSyncToken;
  }
  
  public function getNextSyncToken()
  {
    return $this->nextSyncToken;
  }
  
  public function setPeople($people)
  {
    $this->people = $people;
  }
  
  public function getPeople()
  {
    return $this->people;
  }
}


class_alias(ListDirectoryPeopleResponse::class, 'Google_Service_PeopleService_ListDirectoryPeopleResponse');
