<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1Explanation extends \Google\Collection
{
  protected $collection_key = 'neighbors';
  protected $attributionsType = GoogleCloudAiplatformV1Attribution::class;
  protected $attributionsDataType = 'array';
  protected $neighborsType = GoogleCloudAiplatformV1Neighbor::class;
  protected $neighborsDataType = 'array';

  
  public function setAttributions($attributions)
  {
    $this->attributions = $attributions;
  }
  
  public function getAttributions()
  {
    return $this->attributions;
  }
  
  public function setNeighbors($neighbors)
  {
    $this->neighbors = $neighbors;
  }
  
  public function getNeighbors()
  {
    return $this->neighbors;
  }
}


class_alias(GoogleCloudAiplatformV1Explanation::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1Explanation');
