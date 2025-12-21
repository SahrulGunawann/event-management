<?php


namespace Google\Service\Recommender;

class GoogleCloudRecommenderV1Insight extends \Google\Collection
{
  
  public const CATEGORY_CATEGORY_UNSPECIFIED = 'CATEGORY_UNSPECIFIED';
  
  public const CATEGORY_COST = 'COST';
  
  public const CATEGORY_SECURITY = 'SECURITY';
  
  public const CATEGORY_PERFORMANCE = 'PERFORMANCE';
  
  public const CATEGORY_MANAGEABILITY = 'MANAGEABILITY';
  
  public const CATEGORY_SUSTAINABILITY = 'SUSTAINABILITY';
  
  public const CATEGORY_RELIABILITY = 'RELIABILITY';
  
  public const SEVERITY_SEVERITY_UNSPECIFIED = 'SEVERITY_UNSPECIFIED';
  
  public const SEVERITY_LOW = 'LOW';
  
  public const SEVERITY_MEDIUM = 'MEDIUM';
  
  public const SEVERITY_HIGH = 'HIGH';
  
  public const SEVERITY_CRITICAL = 'CRITICAL';
  protected $collection_key = 'targetResources';
  protected $associatedRecommendationsType = GoogleCloudRecommenderV1InsightRecommendationReference::class;
  protected $associatedRecommendationsDataType = 'array';
  
  public $category;
  
  public $content;
  
  public $description;
  
  public $etag;
  
  public $insightSubtype;
  
  public $lastRefreshTime;
  
  public $name;
  
  public $observationPeriod;
  
  public $severity;
  protected $stateInfoType = GoogleCloudRecommenderV1InsightStateInfo::class;
  protected $stateInfoDataType = '';
  
  public $targetResources;

  
  public function setAssociatedRecommendations($associatedRecommendations)
  {
    $this->associatedRecommendations = $associatedRecommendations;
  }
  
  public function getAssociatedRecommendations()
  {
    return $this->associatedRecommendations;
  }
  
  public function setCategory($category)
  {
    $this->category = $category;
  }
  
  public function getCategory()
  {
    return $this->category;
  }
  
  public function setContent($content)
  {
    $this->content = $content;
  }
  
  public function getContent()
  {
    return $this->content;
  }
  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setEtag($etag)
  {
    $this->etag = $etag;
  }
  
  public function getEtag()
  {
    return $this->etag;
  }
  
  public function setInsightSubtype($insightSubtype)
  {
    $this->insightSubtype = $insightSubtype;
  }
  
  public function getInsightSubtype()
  {
    return $this->insightSubtype;
  }
  
  public function setLastRefreshTime($lastRefreshTime)
  {
    $this->lastRefreshTime = $lastRefreshTime;
  }
  
  public function getLastRefreshTime()
  {
    return $this->lastRefreshTime;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setObservationPeriod($observationPeriod)
  {
    $this->observationPeriod = $observationPeriod;
  }
  
  public function getObservationPeriod()
  {
    return $this->observationPeriod;
  }
  
  public function setSeverity($severity)
  {
    $this->severity = $severity;
  }
  
  public function getSeverity()
  {
    return $this->severity;
  }
  
  public function setStateInfo(GoogleCloudRecommenderV1InsightStateInfo $stateInfo)
  {
    $this->stateInfo = $stateInfo;
  }
  
  public function getStateInfo()
  {
    return $this->stateInfo;
  }
  
  public function setTargetResources($targetResources)
  {
    $this->targetResources = $targetResources;
  }
  
  public function getTargetResources()
  {
    return $this->targetResources;
  }
}


class_alias(GoogleCloudRecommenderV1Insight::class, 'Google_Service_Recommender_GoogleCloudRecommenderV1Insight');
