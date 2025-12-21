<?php


namespace Google\Service\CloudTalentSolution;

class ResponseMetadata extends \Google\Model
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


class_alias(ResponseMetadata::class, 'Google_Service_CloudTalentSolution_ResponseMetadata');
