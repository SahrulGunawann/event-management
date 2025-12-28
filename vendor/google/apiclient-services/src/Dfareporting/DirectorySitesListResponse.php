<?php


namespace Google\Service\Dfareporting;

class DirectorySitesListResponse extends \Google\Collection
{
  protected $collection_key = 'directorySites';
  protected $directorySitesType = DirectorySite::class;
  protected $directorySitesDataType = 'array';
  
  public $kind;
  
  public $nextPageToken;

  
  public function setDirectorySites($directorySites)
  {
    $this->directorySites = $directorySites;
  }
  
  public function getDirectorySites()
  {
    return $this->directorySites;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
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


class_alias(DirectorySitesListResponse::class, 'Google_Service_Dfareporting_DirectorySitesListResponse');
