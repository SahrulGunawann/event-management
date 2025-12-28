<?php


namespace Google\Service\CloudMachineLearningEngine;

class GoogleCloudMlV1RouteMap extends \Google\Model
{
  
  public $health;
  
  public $predict;

  
  public function setHealth($health)
  {
    $this->health = $health;
  }
  
  public function getHealth()
  {
    return $this->health;
  }
  
  public function setPredict($predict)
  {
    $this->predict = $predict;
  }
  
  public function getPredict()
  {
    return $this->predict;
  }
}


class_alias(GoogleCloudMlV1RouteMap::class, 'Google_Service_CloudMachineLearningEngine_GoogleCloudMlV1RouteMap');
