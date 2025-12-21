<?php


namespace Google\Service\Recommender;

class GoogleCloudRecommenderV1RecommenderGenerationConfig extends \Google\Model
{
  
  public $params;

  
  public function setParams($params)
  {
    $this->params = $params;
  }
  
  public function getParams()
  {
    return $this->params;
  }
}


class_alias(GoogleCloudRecommenderV1RecommenderGenerationConfig::class, 'Google_Service_Recommender_GoogleCloudRecommenderV1RecommenderGenerationConfig');
