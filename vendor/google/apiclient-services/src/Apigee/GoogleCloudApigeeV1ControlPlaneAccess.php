<?php


namespace Google\Service\Apigee;

class GoogleCloudApigeeV1ControlPlaneAccess extends \Google\Collection
{
  protected $collection_key = 'synchronizerIdentities';
  
  public $analyticsPublisherIdentities;
  
  public $name;
  
  public $synchronizerIdentities;

  
  public function setAnalyticsPublisherIdentities($analyticsPublisherIdentities)
  {
    $this->analyticsPublisherIdentities = $analyticsPublisherIdentities;
  }
  
  public function getAnalyticsPublisherIdentities()
  {
    return $this->analyticsPublisherIdentities;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setSynchronizerIdentities($synchronizerIdentities)
  {
    $this->synchronizerIdentities = $synchronizerIdentities;
  }
  
  public function getSynchronizerIdentities()
  {
    return $this->synchronizerIdentities;
  }
}


class_alias(GoogleCloudApigeeV1ControlPlaneAccess::class, 'Google_Service_Apigee_GoogleCloudApigeeV1ControlPlaneAccess');
