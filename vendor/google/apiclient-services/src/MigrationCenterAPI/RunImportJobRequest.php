<?php


namespace Google\Service\MigrationCenterAPI;

class RunImportJobRequest extends \Google\Model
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


class_alias(RunImportJobRequest::class, 'Google_Service_MigrationCenterAPI_RunImportJobRequest');
