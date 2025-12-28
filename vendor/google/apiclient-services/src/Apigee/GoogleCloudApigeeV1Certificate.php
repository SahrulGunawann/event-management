<?php


namespace Google\Service\Apigee;

class GoogleCloudApigeeV1Certificate extends \Google\Collection
{
  protected $collection_key = 'certInfo';
  protected $certInfoType = GoogleCloudApigeeV1CertInfo::class;
  protected $certInfoDataType = 'array';

  
  public function setCertInfo($certInfo)
  {
    $this->certInfo = $certInfo;
  }
  
  public function getCertInfo()
  {
    return $this->certInfo;
  }
}


class_alias(GoogleCloudApigeeV1Certificate::class, 'Google_Service_Apigee_GoogleCloudApigeeV1Certificate');
