<?php


namespace Google\Service\Apigee;

class GoogleCloudApigeeV1GenerateDownloadUrlResponse extends \Google\Model
{
  
  public $downloadUri;

  
  public function setDownloadUri($downloadUri)
  {
    $this->downloadUri = $downloadUri;
  }
  
  public function getDownloadUri()
  {
    return $this->downloadUri;
  }
}


class_alias(GoogleCloudApigeeV1GenerateDownloadUrlResponse::class, 'Google_Service_Apigee_GoogleCloudApigeeV1GenerateDownloadUrlResponse');
