<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1NearestNeighborQueryEmbedding extends \Google\Collection
{
  protected $collection_key = 'value';
  
  public $value;

  
  public function setValue($value)
  {
    $this->value = $value;
  }
  
  public function getValue()
  {
    return $this->value;
  }
}


class_alias(GoogleCloudAiplatformV1NearestNeighborQueryEmbedding::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1NearestNeighborQueryEmbedding');
