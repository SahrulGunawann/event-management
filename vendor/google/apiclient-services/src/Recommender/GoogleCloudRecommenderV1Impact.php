<?php


namespace Google\Service\Recommender;

class GoogleCloudRecommenderV1Impact extends \Google\Collection
{
  
  public const CATEGORY_CATEGORY_UNSPECIFIED = 'CATEGORY_UNSPECIFIED';
  
  public const CATEGORY_COST = 'COST';
  
  public const CATEGORY_SECURITY = 'SECURITY';
  
  public const CATEGORY_PERFORMANCE = 'PERFORMANCE';
  
  public const CATEGORY_MANAGEABILITY = 'MANAGEABILITY';
  
  public const CATEGORY_SUSTAINABILITY = 'SUSTAINABILITY';
  
  public const CATEGORY_RELIABILITY = 'RELIABILITY';
  protected $collection_key = 'impactComponents';
  
  public $category;
  protected $costProjectionType = GoogleCloudRecommenderV1CostProjection::class;
  protected $costProjectionDataType = '';
  protected $impactComponentsType = GoogleCloudRecommenderV1Impact::class;
  protected $impactComponentsDataType = 'array';
  protected $reliabilityProjectionType = GoogleCloudRecommenderV1ReliabilityProjection::class;
  protected $reliabilityProjectionDataType = '';
  protected $securityProjectionType = GoogleCloudRecommenderV1SecurityProjection::class;
  protected $securityProjectionDataType = '';
  
  public $service;
  protected $sustainabilityProjectionType = GoogleCloudRecommenderV1SustainabilityProjection::class;
  protected $sustainabilityProjectionDataType = '';

  
  public function setCategory($category)
  {
    $this->category = $category;
  }
  
  public function getCategory()
  {
    return $this->category;
  }
  
  public function setCostProjection(GoogleCloudRecommenderV1CostProjection $costProjection)
  {
    $this->costProjection = $costProjection;
  }
  
  public function getCostProjection()
  {
    return $this->costProjection;
  }
  
  public function setImpactComponents($impactComponents)
  {
    $this->impactComponents = $impactComponents;
  }
  
  public function getImpactComponents()
  {
    return $this->impactComponents;
  }
  
  public function setReliabilityProjection(GoogleCloudRecommenderV1ReliabilityProjection $reliabilityProjection)
  {
    $this->reliabilityProjection = $reliabilityProjection;
  }
  
  public function getReliabilityProjection()
  {
    return $this->reliabilityProjection;
  }
  
  public function setSecurityProjection(GoogleCloudRecommenderV1SecurityProjection $securityProjection)
  {
    $this->securityProjection = $securityProjection;
  }
  
  public function getSecurityProjection()
  {
    return $this->securityProjection;
  }
  
  public function setService($service)
  {
    $this->service = $service;
  }
  
  public function getService()
  {
    return $this->service;
  }
  
  public function setSustainabilityProjection(GoogleCloudRecommenderV1SustainabilityProjection $sustainabilityProjection)
  {
    $this->sustainabilityProjection = $sustainabilityProjection;
  }
  
  public function getSustainabilityProjection()
  {
    return $this->sustainabilityProjection;
  }
}


class_alias(GoogleCloudRecommenderV1Impact::class, 'Google_Service_Recommender_GoogleCloudRecommenderV1Impact');
