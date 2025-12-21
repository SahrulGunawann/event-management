<?php


namespace Google\Service\RapidMigrationAssessment;

class PauseCollectorRequest extends \Google\Model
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


class_alias(PauseCollectorRequest::class, 'Google_Service_RapidMigrationAssessment_PauseCollectorRequest');
