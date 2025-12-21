<?php


namespace Google\Service\Dataproc;

class TerminateSessionRequest extends \Google\Model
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


class_alias(TerminateSessionRequest::class, 'Google_Service_Dataproc_TerminateSessionRequest');
