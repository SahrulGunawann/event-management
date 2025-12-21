<?php


namespace Google\Service\RapidMigrationAssessment;

class RegisterCollectorRequest extends \Google\Model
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


class_alias(RegisterCollectorRequest::class, 'Google_Service_RapidMigrationAssessment_RegisterCollectorRequest');
