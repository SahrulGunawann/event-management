<?php


namespace Google\Service\Integrations;

class GoogleCloudIntegrationsV1alphaListSfdcInstancesResponse extends \Google\Collection
{
  protected $collection_key = 'sfdcInstances';
  
  public $nextPageToken;
  protected $sfdcInstancesType = GoogleCloudIntegrationsV1alphaSfdcInstance::class;
  protected $sfdcInstancesDataType = 'array';

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setSfdcInstances($sfdcInstances)
  {
    $this->sfdcInstances = $sfdcInstances;
  }
  
  public function getSfdcInstances()
  {
    return $this->sfdcInstances;
  }
}


class_alias(GoogleCloudIntegrationsV1alphaListSfdcInstancesResponse::class, 'Google_Service_Integrations_GoogleCloudIntegrationsV1alphaListSfdcInstancesResponse');
