<?php


namespace Google\Service\Baremetalsolution;

class ListVolumesResponse extends \Google\Collection
{
  protected $collection_key = 'volumes';
  
  public $nextPageToken;
  
  public $unreachable;
  protected $volumesType = Volume::class;
  protected $volumesDataType = 'array';

  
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
  
  public function setVolumes($volumes)
  {
    $this->volumes = $volumes;
  }
  
  public function getVolumes()
  {
    return $this->volumes;
  }
}


class_alias(ListVolumesResponse::class, 'Google_Service_Baremetalsolution_ListVolumesResponse');
