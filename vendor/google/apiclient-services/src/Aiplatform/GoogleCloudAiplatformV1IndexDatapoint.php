<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1IndexDatapoint extends \Google\Collection
{
  protected $collection_key = 'restricts';
  protected $crowdingTagType = GoogleCloudAiplatformV1IndexDatapointCrowdingTag::class;
  protected $crowdingTagDataType = '';
  
  public $datapointId;
  
  public $embeddingMetadata;
  
  public $featureVector;
  protected $numericRestrictsType = GoogleCloudAiplatformV1IndexDatapointNumericRestriction::class;
  protected $numericRestrictsDataType = 'array';
  protected $restrictsType = GoogleCloudAiplatformV1IndexDatapointRestriction::class;
  protected $restrictsDataType = 'array';
  protected $sparseEmbeddingType = GoogleCloudAiplatformV1IndexDatapointSparseEmbedding::class;
  protected $sparseEmbeddingDataType = '';

  
  public function setCrowdingTag(GoogleCloudAiplatformV1IndexDatapointCrowdingTag $crowdingTag)
  {
    $this->crowdingTag = $crowdingTag;
  }
  
  public function getCrowdingTag()
  {
    return $this->crowdingTag;
  }
  
  public function setDatapointId($datapointId)
  {
    $this->datapointId = $datapointId;
  }
  
  public function getDatapointId()
  {
    return $this->datapointId;
  }
  
  public function setEmbeddingMetadata($embeddingMetadata)
  {
    $this->embeddingMetadata = $embeddingMetadata;
  }
  
  public function getEmbeddingMetadata()
  {
    return $this->embeddingMetadata;
  }
  
  public function setFeatureVector($featureVector)
  {
    $this->featureVector = $featureVector;
  }
  
  public function getFeatureVector()
  {
    return $this->featureVector;
  }
  
  public function setNumericRestricts($numericRestricts)
  {
    $this->numericRestricts = $numericRestricts;
  }
  
  public function getNumericRestricts()
  {
    return $this->numericRestricts;
  }
  
  public function setRestricts($restricts)
  {
    $this->restricts = $restricts;
  }
  
  public function getRestricts()
  {
    return $this->restricts;
  }
  
  public function setSparseEmbedding(GoogleCloudAiplatformV1IndexDatapointSparseEmbedding $sparseEmbedding)
  {
    $this->sparseEmbedding = $sparseEmbedding;
  }
  
  public function getSparseEmbedding()
  {
    return $this->sparseEmbedding;
  }
}


class_alias(GoogleCloudAiplatformV1IndexDatapoint::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1IndexDatapoint');
