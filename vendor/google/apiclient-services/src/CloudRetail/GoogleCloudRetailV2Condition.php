<?php


namespace Google\Service\CloudRetail;

class GoogleCloudRetailV2Condition extends \Google\Collection
{
  protected $collection_key = 'queryTerms';
  protected $activeTimeRangeType = GoogleCloudRetailV2ConditionTimeRange::class;
  protected $activeTimeRangeDataType = 'array';
  
  public $pageCategories;
  protected $queryTermsType = GoogleCloudRetailV2ConditionQueryTerm::class;
  protected $queryTermsDataType = 'array';

  
  public function setActiveTimeRange($activeTimeRange)
  {
    $this->activeTimeRange = $activeTimeRange;
  }
  
  public function getActiveTimeRange()
  {
    return $this->activeTimeRange;
  }
  
  public function setPageCategories($pageCategories)
  {
    $this->pageCategories = $pageCategories;
  }
  
  public function getPageCategories()
  {
    return $this->pageCategories;
  }
  
  public function setQueryTerms($queryTerms)
  {
    $this->queryTerms = $queryTerms;
  }
  
  public function getQueryTerms()
  {
    return $this->queryTerms;
  }
}


class_alias(GoogleCloudRetailV2Condition::class, 'Google_Service_CloudRetail_GoogleCloudRetailV2Condition');
