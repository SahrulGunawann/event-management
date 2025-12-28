<?php


namespace Google\Service\VMwareEngine;

class UndeletePrivateCloudRequest extends \Google\Model
{
  
  public $requestId;

  
  public function setRequestId($requestId)
  {
    $this->requestId = $requestId;
  }
  
  public function getRequestId()
  {
    return $this->requestId;
  }
}


class_alias(UndeletePrivateCloudRequest::class, 'Google_Service_VMwareEngine_UndeletePrivateCloudRequest');
