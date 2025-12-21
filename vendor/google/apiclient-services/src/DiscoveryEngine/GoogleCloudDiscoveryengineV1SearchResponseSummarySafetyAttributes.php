<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1SearchResponseSummarySafetyAttributes extends \Google\Collection
{
  protected $collection_key = 'scores';
  
  public $categories;
  
  public $scores;

  
  public function setCategories($categories)
  {
    $this->categories = $categories;
  }
  
  public function getCategories()
  {
    return $this->categories;
  }
  
  public function setScores($scores)
  {
    $this->scores = $scores;
  }
  
  public function getScores()
  {
    return $this->scores;
  }
}


class_alias(GoogleCloudDiscoveryengineV1SearchResponseSummarySafetyAttributes::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1SearchResponseSummarySafetyAttributes');
