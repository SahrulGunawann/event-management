<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1ModelExplanation extends \Google\Collection
{
  protected $collection_key = 'meanAttributions';
  protected $meanAttributionsType = GoogleCloudAiplatformV1Attribution::class;
  protected $meanAttributionsDataType = 'array';

  
  public function setMeanAttributions($meanAttributions)
  {
    $this->meanAttributions = $meanAttributions;
  }
  
  public function getMeanAttributions()
  {
    return $this->meanAttributions;
  }
}


class_alias(GoogleCloudAiplatformV1ModelExplanation::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1ModelExplanation');
