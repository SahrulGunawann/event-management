<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1VertexAISearch extends \Google\Collection
{
  protected $collection_key = 'dataStoreSpecs';
  protected $dataStoreSpecsType = GoogleCloudAiplatformV1VertexAISearchDataStoreSpec::class;
  protected $dataStoreSpecsDataType = 'array';
  
  public $datastore;
  
  public $engine;
  
  public $filter;
  
  public $maxResults;

  
  public function setDataStoreSpecs($dataStoreSpecs)
  {
    $this->dataStoreSpecs = $dataStoreSpecs;
  }
  
  public function getDataStoreSpecs()
  {
    return $this->dataStoreSpecs;
  }
  
  public function setDatastore($datastore)
  {
    $this->datastore = $datastore;
  }
  
  public function getDatastore()
  {
    return $this->datastore;
  }
  
  public function setEngine($engine)
  {
    $this->engine = $engine;
  }
  
  public function getEngine()
  {
    return $this->engine;
  }
  
  public function setFilter($filter)
  {
    $this->filter = $filter;
  }
  
  public function getFilter()
  {
    return $this->filter;
  }
  
  public function setMaxResults($maxResults)
  {
    $this->maxResults = $maxResults;
  }
  
  public function getMaxResults()
  {
    return $this->maxResults;
  }
}


class_alias(GoogleCloudAiplatformV1VertexAISearch::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1VertexAISearch');
