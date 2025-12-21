<?php


namespace Google\Service\MigrationCenterAPI;

class ValidateImportJobRequest extends \Google\Model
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


class_alias(ValidateImportJobRequest::class, 'Google_Service_MigrationCenterAPI_ValidateImportJobRequest');
