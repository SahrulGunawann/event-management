<?php


namespace Google\Service\APIhub;

class GoogleCloudApihubV1CollectApiDataRequest extends \Google\Model
{
  
  public const COLLECTION_TYPE_COLLECTION_TYPE_UNSPECIFIED = 'COLLECTION_TYPE_UNSPECIFIED';
  
  public const COLLECTION_TYPE_COLLECTION_TYPE_UPSERT = 'COLLECTION_TYPE_UPSERT';
  
  public const COLLECTION_TYPE_COLLECTION_TYPE_DELETE = 'COLLECTION_TYPE_DELETE';
  
  public $actionId;
  protected $apiDataType = GoogleCloudApihubV1ApiData::class;
  protected $apiDataDataType = '';
  
  public $collectionType;
  
  public $pluginInstance;

  
  public function setActionId($actionId)
  {
    $this->actionId = $actionId;
  }
  
  public function getActionId()
  {
    return $this->actionId;
  }
  
  public function setApiData(GoogleCloudApihubV1ApiData $apiData)
  {
    $this->apiData = $apiData;
  }
  
  public function getApiData()
  {
    return $this->apiData;
  }
  
  public function setCollectionType($collectionType)
  {
    $this->collectionType = $collectionType;
  }
  
  public function getCollectionType()
  {
    return $this->collectionType;
  }
  
  public function setPluginInstance($pluginInstance)
  {
    $this->pluginInstance = $pluginInstance;
  }
  
  public function getPluginInstance()
  {
    return $this->pluginInstance;
  }
}


class_alias(GoogleCloudApihubV1CollectApiDataRequest::class, 'Google_Service_APIhub_GoogleCloudApihubV1CollectApiDataRequest');
