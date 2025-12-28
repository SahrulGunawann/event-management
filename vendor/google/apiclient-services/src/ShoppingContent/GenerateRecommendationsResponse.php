<?php


namespace Google\Service\ShoppingContent;

class GenerateRecommendationsResponse extends \Google\Collection
{
  protected $collection_key = 'recommendations';
  protected $recommendationsType = Recommendation::class;
  protected $recommendationsDataType = 'array';
  
  public $responseToken;

  
  public function setRecommendations($recommendations)
  {
    $this->recommendations = $recommendations;
  }
  
  public function getRecommendations()
  {
    return $this->recommendations;
  }
  
  public function setResponseToken($responseToken)
  {
    $this->responseToken = $responseToken;
  }
  
  public function getResponseToken()
  {
    return $this->responseToken;
  }
}


class_alias(GenerateRecommendationsResponse::class, 'Google_Service_ShoppingContent_GenerateRecommendationsResponse');
