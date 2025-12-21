<?php


namespace Google\Service\Directory;

class Buildings extends \Google\Collection
{
  protected $collection_key = 'buildings';
  protected $buildingsType = Building::class;
  protected $buildingsDataType = 'array';
  
  public $etag;
  
  public $kind;
  
  public $nextPageToken;

  
  public function setBuildings($buildings)
  {
    $this->buildings = $buildings;
  }
  
  public function getBuildings()
  {
    return $this->buildings;
  }
  
  public function setEtag($etag)
  {
    $this->etag = $etag;
  }
  
  public function getEtag()
  {
    return $this->etag;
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


class_alias(Buildings::class, 'Google_Service_Directory_Buildings');
