<?php


namespace Google\Service\Apigee;

class GoogleCloudApigeeV1GenerateUploadUrlResponse extends \Google\Model
{
  
  public $uploadUri;

  
  public function setUploadUri($uploadUri)
  {
    $this->uploadUri = $uploadUri;
  }
  
  public function getUploadUri()
  {
    return $this->uploadUri;
  }
}


class_alias(GoogleCloudApigeeV1GenerateUploadUrlResponse::class, 'Google_Service_Apigee_GoogleCloudApigeeV1GenerateUploadUrlResponse');
