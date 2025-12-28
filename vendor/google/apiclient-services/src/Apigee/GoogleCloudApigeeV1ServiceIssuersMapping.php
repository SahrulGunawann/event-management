<?php


namespace Google\Service\Apigee;

class GoogleCloudApigeeV1ServiceIssuersMapping extends \Google\Collection
{
  protected $collection_key = 'emailIds';
  
  public $emailIds;
  
  public $service;

  
  public function setEmailIds($emailIds)
  {
    $this->emailIds = $emailIds;
  }
  
  public function getEmailIds()
  {
    return $this->emailIds;
  }
  
  public function setService($service)
  {
    $this->service = $service;
  }
  
  public function getService()
  {
    return $this->service;
  }
}


class_alias(GoogleCloudApigeeV1ServiceIssuersMapping::class, 'Google_Service_Apigee_GoogleCloudApigeeV1ServiceIssuersMapping');
