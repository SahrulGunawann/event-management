<?php


namespace Google\Service\BusinessProfilePerformance;

class SearchKeywordCount extends \Google\Model
{
  protected $insightsValueType = InsightsValue::class;
  protected $insightsValueDataType = '';
  
  public $searchKeyword;

  
  public function setInsightsValue(InsightsValue $insightsValue)
  {
    $this->insightsValue = $insightsValue;
  }
  
  public function getInsightsValue()
  {
    return $this->insightsValue;
  }
  
  public function setSearchKeyword($searchKeyword)
  {
    $this->searchKeyword = $searchKeyword;
  }
  
  public function getSearchKeyword()
  {
    return $this->searchKeyword;
  }
}


class_alias(SearchKeywordCount::class, 'Google_Service_BusinessProfilePerformance_SearchKeywordCount');
