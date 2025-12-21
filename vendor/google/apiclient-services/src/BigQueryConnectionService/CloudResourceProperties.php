<?php


namespace Google\Service\BigQueryConnectionService;

class CloudResourceProperties extends \Google\Model
{
  
  public $serviceAccountId;

  
  public function setServiceAccountId($serviceAccountId)
  {
    $this->serviceAccountId = $serviceAccountId;
  }
  
  public function getServiceAccountId()
  {
    return $this->serviceAccountId;
  }
}


class_alias(CloudResourceProperties::class, 'Google_Service_BigQueryConnectionService_CloudResourceProperties');
