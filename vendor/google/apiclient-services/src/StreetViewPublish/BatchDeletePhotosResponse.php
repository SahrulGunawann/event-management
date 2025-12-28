<?php


namespace Google\Service\StreetViewPublish;

class BatchDeletePhotosResponse extends \Google\Collection
{
  protected $collection_key = 'status';
  protected $statusType = Status::class;
  protected $statusDataType = 'array';

  
  public function setStatus($status)
  {
    $this->status = $status;
  }
  
  public function getStatus()
  {
    return $this->status;
  }
}


class_alias(BatchDeletePhotosResponse::class, 'Google_Service_StreetViewPublish_BatchDeletePhotosResponse');
