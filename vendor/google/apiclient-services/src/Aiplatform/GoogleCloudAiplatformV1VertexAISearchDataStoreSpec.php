<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1VertexAISearchDataStoreSpec extends \Google\Model
{
  
  public $dataStore;
  
  public $filter;

  
  public function setDataStore($dataStore)
  {
    $this->dataStore = $dataStore;
  }
  
  public function getDataStore()
  {
    return $this->dataStore;
  }
  
  public function setFilter($filter)
  {
    $this->filter = $filter;
  }
  
  public function getFilter()
  {
    return $this->filter;
  }
}


class_alias(GoogleCloudAiplatformV1VertexAISearchDataStoreSpec::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1VertexAISearchDataStoreSpec');
