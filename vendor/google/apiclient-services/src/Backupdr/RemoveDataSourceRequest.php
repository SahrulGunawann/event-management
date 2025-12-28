<?php


namespace Google\Service\Backupdr;

class RemoveDataSourceRequest extends \Google\Model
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


class_alias(RemoveDataSourceRequest::class, 'Google_Service_Backupdr_RemoveDataSourceRequest');
