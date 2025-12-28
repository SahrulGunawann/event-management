<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1NearestNeighborQuery extends \Google\Collection
{
  protected $collection_key = 'stringFilters';
  protected $embeddingType = GoogleCloudAiplatformV1NearestNeighborQueryEmbedding::class;
  protected $embeddingDataType = '';
  
  public $entityId;
  
  public $neighborCount;
  protected $numericFiltersType = GoogleCloudAiplatformV1NearestNeighborQueryNumericFilter::class;
  protected $numericFiltersDataType = 'array';
  protected $parametersType = GoogleCloudAiplatformV1NearestNeighborQueryParameters::class;
  protected $parametersDataType = '';
  
  public $perCrowdingAttributeNeighborCount;
  protected $stringFiltersType = GoogleCloudAiplatformV1NearestNeighborQueryStringFilter::class;
  protected $stringFiltersDataType = 'array';

  
  public function setEmbedding(GoogleCloudAiplatformV1NearestNeighborQueryEmbedding $embedding)
  {
    $this->embedding = $embedding;
  }
  
  public function getEmbedding()
  {
    return $this->embedding;
  }
  
  public function setEntityId($entityId)
  {
    $this->entityId = $entityId;
  }
  
  public function getEntityId()
  {
    return $this->entityId;
  }
  
  public function setNeighborCount($neighborCount)
  {
    $this->neighborCount = $neighborCount;
  }
  
  public function getNeighborCount()
  {
    return $this->neighborCount;
  }
  
  public function setNumericFilters($numericFilters)
  {
    $this->numericFilters = $numericFilters;
  }
  
  public function getNumericFilters()
  {
    return $this->numericFilters;
  }
  
  public function setParameters(GoogleCloudAiplatformV1NearestNeighborQueryParameters $parameters)
  {
    $this->parameters = $parameters;
  }
  
  public function getParameters()
  {
    return $this->parameters;
  }
  
  public function setPerCrowdingAttributeNeighborCount($perCrowdingAttributeNeighborCount)
  {
    $this->perCrowdingAttributeNeighborCount = $perCrowdingAttributeNeighborCount;
  }
  
  public function getPerCrowdingAttributeNeighborCount()
  {
    return $this->perCrowdingAttributeNeighborCount;
  }
  
  public function setStringFilters($stringFilters)
  {
    $this->stringFilters = $stringFilters;
  }
  
  public function getStringFilters()
  {
    return $this->stringFilters;
  }
}


class_alias(GoogleCloudAiplatformV1NearestNeighborQuery::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1NearestNeighborQuery');
