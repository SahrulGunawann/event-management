<?php


namespace Google\Service\RecommendationsAI;

class GoogleCloudRecommendationengineV1beta1InputConfig extends \Google\Model
{
  protected $bigQuerySourceType = GoogleCloudRecommendationengineV1beta1BigQuerySource::class;
  protected $bigQuerySourceDataType = '';
  protected $catalogInlineSourceType = GoogleCloudRecommendationengineV1beta1CatalogInlineSource::class;
  protected $catalogInlineSourceDataType = '';
  protected $gcsSourceType = GoogleCloudRecommendationengineV1beta1GcsSource::class;
  protected $gcsSourceDataType = '';
  protected $userEventInlineSourceType = GoogleCloudRecommendationengineV1beta1UserEventInlineSource::class;
  protected $userEventInlineSourceDataType = '';

  
  public function setBigQuerySource(GoogleCloudRecommendationengineV1beta1BigQuerySource $bigQuerySource)
  {
    $this->bigQuerySource = $bigQuerySource;
  }
  
  public function getBigQuerySource()
  {
    return $this->bigQuerySource;
  }
  
  public function setCatalogInlineSource(GoogleCloudRecommendationengineV1beta1CatalogInlineSource $catalogInlineSource)
  {
    $this->catalogInlineSource = $catalogInlineSource;
  }
  
  public function getCatalogInlineSource()
  {
    return $this->catalogInlineSource;
  }
  
  public function setGcsSource(GoogleCloudRecommendationengineV1beta1GcsSource $gcsSource)
  {
    $this->gcsSource = $gcsSource;
  }
  
  public function getGcsSource()
  {
    return $this->gcsSource;
  }
  
  public function setUserEventInlineSource(GoogleCloudRecommendationengineV1beta1UserEventInlineSource $userEventInlineSource)
  {
    $this->userEventInlineSource = $userEventInlineSource;
  }
  
  public function getUserEventInlineSource()
  {
    return $this->userEventInlineSource;
  }
}


class_alias(GoogleCloudRecommendationengineV1beta1InputConfig::class, 'Google_Service_RecommendationsAI_GoogleCloudRecommendationengineV1beta1InputConfig');
