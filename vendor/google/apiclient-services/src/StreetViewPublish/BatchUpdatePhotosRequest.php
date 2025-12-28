<?php


namespace Google\Service\StreetViewPublish;

class BatchUpdatePhotosRequest extends \Google\Collection
{
  protected $collection_key = 'updatePhotoRequests';
  protected $updatePhotoRequestsType = UpdatePhotoRequest::class;
  protected $updatePhotoRequestsDataType = 'array';

  
  public function setUpdatePhotoRequests($updatePhotoRequests)
  {
    $this->updatePhotoRequests = $updatePhotoRequests;
  }
  
  public function getUpdatePhotoRequests()
  {
    return $this->updatePhotoRequests;
  }
}


class_alias(BatchUpdatePhotosRequest::class, 'Google_Service_StreetViewPublish_BatchUpdatePhotosRequest');
