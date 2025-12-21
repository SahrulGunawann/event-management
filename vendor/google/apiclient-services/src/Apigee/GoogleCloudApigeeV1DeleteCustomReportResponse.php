<?php


namespace Google\Service\Apigee;

class GoogleCloudApigeeV1DeleteCustomReportResponse extends \Google\Model
{
  
  public $message;

  
  public function setMessage($message)
  {
    $this->message = $message;
  }
  
  public function getMessage()
  {
    return $this->message;
  }
}


class_alias(GoogleCloudApigeeV1DeleteCustomReportResponse::class, 'Google_Service_Apigee_GoogleCloudApigeeV1DeleteCustomReportResponse');
