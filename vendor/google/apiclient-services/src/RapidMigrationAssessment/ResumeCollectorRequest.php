<?php


namespace Google\Service\RapidMigrationAssessment;

class ResumeCollectorRequest extends \Google\Model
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


class_alias(ResumeCollectorRequest::class, 'Google_Service_RapidMigrationAssessment_ResumeCollectorRequest');
