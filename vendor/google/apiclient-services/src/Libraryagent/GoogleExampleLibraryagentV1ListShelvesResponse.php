<?php


namespace Google\Service\Libraryagent;

class GoogleExampleLibraryagentV1ListShelvesResponse extends \Google\Collection
{
  protected $collection_key = 'shelves';
  
  public $nextPageToken;
  protected $shelvesType = GoogleExampleLibraryagentV1Shelf::class;
  protected $shelvesDataType = 'array';

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setShelves($shelves)
  {
    $this->shelves = $shelves;
  }
  
  public function getShelves()
  {
    return $this->shelves;
  }
}


class_alias(GoogleExampleLibraryagentV1ListShelvesResponse::class, 'Google_Service_Libraryagent_GoogleExampleLibraryagentV1ListShelvesResponse');
