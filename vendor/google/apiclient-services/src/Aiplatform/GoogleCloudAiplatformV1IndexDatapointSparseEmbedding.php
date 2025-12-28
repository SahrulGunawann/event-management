<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1IndexDatapointSparseEmbedding extends \Google\Collection
{
  protected $collection_key = 'values';
  
  public $dimensions;
  
  public $values;

  
  public function setDimensions($dimensions)
  {
    $this->dimensions = $dimensions;
  }
  
  public function getDimensions()
  {
    return $this->dimensions;
  }
  
  public function setValues($values)
  {
    $this->values = $values;
  }
  
  public function getValues()
  {
    return $this->values;
  }
}


class_alias(GoogleCloudAiplatformV1IndexDatapointSparseEmbedding::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1IndexDatapointSparseEmbedding');
