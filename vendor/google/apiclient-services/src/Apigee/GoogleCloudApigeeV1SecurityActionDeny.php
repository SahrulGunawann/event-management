<?php


namespace Google\Service\Apigee;

class GoogleCloudApigeeV1SecurityActionDeny extends \Google\Model
{
  
  public $responseCode;

  
  public function setResponseCode($responseCode)
  {
    $this->responseCode = $responseCode;
  }
  
  public function getResponseCode()
  {
    return $this->responseCode;
  }
}


class_alias(GoogleCloudApigeeV1SecurityActionDeny::class, 'Google_Service_Apigee_GoogleCloudApigeeV1SecurityActionDeny');
