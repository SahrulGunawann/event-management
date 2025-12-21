<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1RagRetrievalConfigFilter extends \Google\Model
{
  
  public $metadataFilter;
  
  public $vectorDistanceThreshold;
  
  public $vectorSimilarityThreshold;

  
  public function setMetadataFilter($metadataFilter)
  {
    $this->metadataFilter = $metadataFilter;
  }
  
  public function getMetadataFilter()
  {
    return $this->metadataFilter;
  }
  public function setVectorDistanceThreshold($vectorDistanceThreshold)
  {
    $this->vectorDistanceThreshold = $vectorDistanceThreshold;
  }
  public function getVectorDistanceThreshold()
  {
    return $this->vectorDistanceThreshold;
  }
  public function setVectorSimilarityThreshold($vectorSimilarityThreshold)
  {
    $this->vectorSimilarityThreshold = $vectorSimilarityThreshold;
  }
  public function getVectorSimilarityThreshold()
  {
    return $this->vectorSimilarityThreshold;
  }
}


class_alias(GoogleCloudAiplatformV1RagRetrievalConfigFilter::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1RagRetrievalConfigFilter');
