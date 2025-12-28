<?php


namespace Google\Service\StreetViewPublish;

class BatchDeletePhotosRequest extends \Google\Collection
{
  protected $collection_key = 'photoIds';
  
  public $photoIds;

  
  public function setPhotoIds($photoIds)
  {
    $this->photoIds = $photoIds;
  }
  
  public function getPhotoIds()
  {
    return $this->photoIds;
  }
}


class_alias(BatchDeletePhotosRequest::class, 'Google_Service_StreetViewPublish_BatchDeletePhotosRequest');
