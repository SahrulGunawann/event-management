<?php


namespace Google\Service\VMwareEngine;

class ResetNsxCredentialsRequest extends \Google\Model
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


class_alias(ResetNsxCredentialsRequest::class, 'Google_Service_VMwareEngine_ResetNsxCredentialsRequest');
