<?php


namespace Google\Service\NetworkServices;

class ListMeshesResponse extends \Google\Collection
{
  protected $collection_key = 'unreachable';
  protected $meshesType = Mesh::class;
  protected $meshesDataType = 'array';
  
  public $nextPageToken;
  
  public $unreachable;

  
  public function setMeshes($meshes)
  {
    $this->meshes = $meshes;
  }
  
  public function getMeshes()
  {
    return $this->meshes;
  }
  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setUnreachable($unreachable)
  {
    $this->unreachable = $unreachable;
  }
  
  public function getUnreachable()
  {
    return $this->unreachable;
  }
}


class_alias(ListMeshesResponse::class, 'Google_Service_NetworkServices_ListMeshesResponse');
