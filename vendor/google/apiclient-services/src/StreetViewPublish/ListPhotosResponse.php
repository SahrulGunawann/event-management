<?php


namespace Google\Service\StreetViewPublish;

class ListPhotosResponse extends \Google\Collection
{
  protected $collection_key = 'photos';
  
  public $nextPageToken;
  protected $photosType = Photo::class;
  protected $photosDataType = 'array';

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setPhotos($photos)
  {
    $this->photos = $photos;
  }
  
  public function getPhotos()
  {
    return $this->photos;
  }
}


class_alias(ListPhotosResponse::class, 'Google_Service_StreetViewPublish_ListPhotosResponse');
