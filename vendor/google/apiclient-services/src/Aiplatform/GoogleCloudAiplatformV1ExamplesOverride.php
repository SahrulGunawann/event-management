<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1ExamplesOverride extends \Google\Collection
{
  
  public const DATA_FORMAT_DATA_FORMAT_UNSPECIFIED = 'DATA_FORMAT_UNSPECIFIED';
  
  public const DATA_FORMAT_INSTANCES = 'INSTANCES';
  
  public const DATA_FORMAT_EMBEDDINGS = 'EMBEDDINGS';
  protected $collection_key = 'restrictions';
  
  public $crowdingCount;
  
  public $dataFormat;
  
  public $neighborCount;
  protected $restrictionsType = GoogleCloudAiplatformV1ExamplesRestrictionsNamespace::class;
  protected $restrictionsDataType = 'array';
  
  public $returnEmbeddings;

  
  public function setCrowdingCount($crowdingCount)
  {
    $this->crowdingCount = $crowdingCount;
  }
  
  public function getCrowdingCount()
  {
    return $this->crowdingCount;
  }
  
  public function setDataFormat($dataFormat)
  {
    $this->dataFormat = $dataFormat;
  }
  
  public function getDataFormat()
  {
    return $this->dataFormat;
  }
  
  public function setNeighborCount($neighborCount)
  {
    $this->neighborCount = $neighborCount;
  }
  
  public function getNeighborCount()
  {
    return $this->neighborCount;
  }
  
  public function setRestrictions($restrictions)
  {
    $this->restrictions = $restrictions;
  }
  
  public function getRestrictions()
  {
    return $this->restrictions;
  }
  
  public function setReturnEmbeddings($returnEmbeddings)
  {
    $this->returnEmbeddings = $returnEmbeddings;
  }
  
  public function getReturnEmbeddings()
  {
    return $this->returnEmbeddings;
  }
}


class_alias(GoogleCloudAiplatformV1ExamplesOverride::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1ExamplesOverride');
