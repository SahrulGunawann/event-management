<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1SetUpDataConnectorRequest extends \Google\Model
{
  
  public $collectionDisplayName;
  
  public $collectionId;
  protected $dataConnectorType = GoogleCloudDiscoveryengineV1DataConnector::class;
  protected $dataConnectorDataType = '';

  
  public function setCollectionDisplayName($collectionDisplayName)
  {
    $this->collectionDisplayName = $collectionDisplayName;
  }
  
  public function getCollectionDisplayName()
  {
    return $this->collectionDisplayName;
  }
  
  public function setCollectionId($collectionId)
  {
    $this->collectionId = $collectionId;
  }
  
  public function getCollectionId()
  {
    return $this->collectionId;
  }
  
  public function setDataConnector(GoogleCloudDiscoveryengineV1DataConnector $dataConnector)
  {
    $this->dataConnector = $dataConnector;
  }
  
  public function getDataConnector()
  {
    return $this->dataConnector;
  }
}


class_alias(GoogleCloudDiscoveryengineV1SetUpDataConnectorRequest::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1SetUpDataConnectorRequest');
