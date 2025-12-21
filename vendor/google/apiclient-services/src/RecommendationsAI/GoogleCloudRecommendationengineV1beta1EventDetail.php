<?php


namespace Google\Service\RecommendationsAI;

class GoogleCloudRecommendationengineV1beta1EventDetail extends \Google\Collection
{
  protected $collection_key = 'experimentIds';
  protected $eventAttributesType = GoogleCloudRecommendationengineV1beta1FeatureMap::class;
  protected $eventAttributesDataType = '';
  
  public $experimentIds;
  
  public $pageViewId;
  
  public $recommendationToken;
  
  public $referrerUri;
  
  public $uri;

  
  public function setEventAttributes(GoogleCloudRecommendationengineV1beta1FeatureMap $eventAttributes)
  {
    $this->eventAttributes = $eventAttributes;
  }
  
  public function getEventAttributes()
  {
    return $this->eventAttributes;
  }
  
  public function setExperimentIds($experimentIds)
  {
    $this->experimentIds = $experimentIds;
  }
  
  public function getExperimentIds()
  {
    return $this->experimentIds;
  }
  
  public function setPageViewId($pageViewId)
  {
    $this->pageViewId = $pageViewId;
  }
  
  public function getPageViewId()
  {
    return $this->pageViewId;
  }
  
  public function setRecommendationToken($recommendationToken)
  {
    $this->recommendationToken = $recommendationToken;
  }
  
  public function getRecommendationToken()
  {
    return $this->recommendationToken;
  }
  
  public function setReferrerUri($referrerUri)
  {
    $this->referrerUri = $referrerUri;
  }
  
  public function getReferrerUri()
  {
    return $this->referrerUri;
  }
  
  public function setUri($uri)
  {
    $this->uri = $uri;
  }
  
  public function getUri()
  {
    return $this->uri;
  }
}


class_alias(GoogleCloudRecommendationengineV1beta1EventDetail::class, 'Google_Service_RecommendationsAI_GoogleCloudRecommendationengineV1beta1EventDetail');
