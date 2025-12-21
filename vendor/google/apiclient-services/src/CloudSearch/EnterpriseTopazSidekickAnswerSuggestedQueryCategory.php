<?php


namespace Google\Service\CloudSearch;

class EnterpriseTopazSidekickAnswerSuggestedQueryCategory extends \Google\Collection
{
  
  public const CATEGORY_UNKNOWN = 'UNKNOWN';
  
  public const CATEGORY_CALENDAR = 'CALENDAR';
  
  public const CATEGORY_DOCUMENT = 'DOCUMENT';
  
  public const CATEGORY_PEOPLE = 'PEOPLE';
  protected $collection_key = 'query';
  
  public $category;
  
  public $isEnabled;
  
  public $query;

  
  public function setCategory($category)
  {
    $this->category = $category;
  }
  
  public function getCategory()
  {
    return $this->category;
  }
  
  public function setIsEnabled($isEnabled)
  {
    $this->isEnabled = $isEnabled;
  }
  
  public function getIsEnabled()
  {
    return $this->isEnabled;
  }
  
  public function setQuery($query)
  {
    $this->query = $query;
  }
  
  public function getQuery()
  {
    return $this->query;
  }
}


class_alias(EnterpriseTopazSidekickAnswerSuggestedQueryCategory::class, 'Google_Service_CloudSearch_EnterpriseTopazSidekickAnswerSuggestedQueryCategory');
