<?php


namespace Google\Service\PeopleService;

class SearchDirectoryPeopleResponse extends \Google\Collection
{
  protected $collection_key = 'people';
  
  public $nextPageToken;
  protected $peopleType = Person::class;
  protected $peopleDataType = 'array';
  
  public $totalSize;

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setPeople($people)
  {
    $this->people = $people;
  }
  
  public function getPeople()
  {
    return $this->people;
  }
  
  public function setTotalSize($totalSize)
  {
    $this->totalSize = $totalSize;
  }
  
  public function getTotalSize()
  {
    return $this->totalSize;
  }
}


class_alias(SearchDirectoryPeopleResponse::class, 'Google_Service_PeopleService_SearchDirectoryPeopleResponse');
