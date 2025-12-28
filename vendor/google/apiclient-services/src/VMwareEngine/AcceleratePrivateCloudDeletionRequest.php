<?php


namespace Google\Service\VMwareEngine;

class AcceleratePrivateCloudDeletionRequest extends \Google\Model
{
  
  public $etag;
  
  public $requestId;

  
  public function setEtag($etag)
  {
    $this->etag = $etag;
  }
  
  public function getEtag()
  {
    return $this->etag;
  }
  
  public function setRequestId($requestId)
  {
    $this->requestId = $requestId;
  }
  
  public function getRequestId()
  {
    return $this->requestId;
  }
}


class_alias(AcceleratePrivateCloudDeletionRequest::class, 'Google_Service_VMwareEngine_AcceleratePrivateCloudDeletionRequest');
