<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1Neighbor extends \Google\Model
{
  
  public $neighborDistance;
  
  public $neighborId;

  public function setNeighborDistance($neighborDistance)
  {
    $this->neighborDistance = $neighborDistance;
  }
  public function getNeighborDistance()
  {
    return $this->neighborDistance;
  }
  
  public function setNeighborId($neighborId)
  {
    $this->neighborId = $neighborId;
  }
  
  public function getNeighborId()
  {
    return $this->neighborId;
  }
}


class_alias(GoogleCloudAiplatformV1Neighbor::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1Neighbor');
