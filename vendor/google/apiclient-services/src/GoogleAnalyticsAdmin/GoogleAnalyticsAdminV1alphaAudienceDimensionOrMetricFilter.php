<?php


namespace Google\Service\GoogleAnalyticsAdmin;

class GoogleAnalyticsAdminV1alphaAudienceDimensionOrMetricFilter extends \Google\Model
{
  
  public $atAnyPointInTime;
  protected $betweenFilterType = GoogleAnalyticsAdminV1alphaAudienceDimensionOrMetricFilterBetweenFilter::class;
  protected $betweenFilterDataType = '';
  
  public $fieldName;
  
  public $inAnyNDayPeriod;
  protected $inListFilterType = GoogleAnalyticsAdminV1alphaAudienceDimensionOrMetricFilterInListFilter::class;
  protected $inListFilterDataType = '';
  protected $numericFilterType = GoogleAnalyticsAdminV1alphaAudienceDimensionOrMetricFilterNumericFilter::class;
  protected $numericFilterDataType = '';
  protected $stringFilterType = GoogleAnalyticsAdminV1alphaAudienceDimensionOrMetricFilterStringFilter::class;
  protected $stringFilterDataType = '';

  
  public function setAtAnyPointInTime($atAnyPointInTime)
  {
    $this->atAnyPointInTime = $atAnyPointInTime;
  }
  
  public function getAtAnyPointInTime()
  {
    return $this->atAnyPointInTime;
  }
  
  public function setBetweenFilter(GoogleAnalyticsAdminV1alphaAudienceDimensionOrMetricFilterBetweenFilter $betweenFilter)
  {
    $this->betweenFilter = $betweenFilter;
  }
  
  public function getBetweenFilter()
  {
    return $this->betweenFilter;
  }
  
  public function setFieldName($fieldName)
  {
    $this->fieldName = $fieldName;
  }
  
  public function getFieldName()
  {
    return $this->fieldName;
  }
  
  public function setInAnyNDayPeriod($inAnyNDayPeriod)
  {
    $this->inAnyNDayPeriod = $inAnyNDayPeriod;
  }
  
  public function getInAnyNDayPeriod()
  {
    return $this->inAnyNDayPeriod;
  }
  
  public function setInListFilter(GoogleAnalyticsAdminV1alphaAudienceDimensionOrMetricFilterInListFilter $inListFilter)
  {
    $this->inListFilter = $inListFilter;
  }
  
  public function getInListFilter()
  {
    return $this->inListFilter;
  }
  
  public function setNumericFilter(GoogleAnalyticsAdminV1alphaAudienceDimensionOrMetricFilterNumericFilter $numericFilter)
  {
    $this->numericFilter = $numericFilter;
  }
  
  public function getNumericFilter()
  {
    return $this->numericFilter;
  }
  
  public function setStringFilter(GoogleAnalyticsAdminV1alphaAudienceDimensionOrMetricFilterStringFilter $stringFilter)
  {
    $this->stringFilter = $stringFilter;
  }
  
  public function getStringFilter()
  {
    return $this->stringFilter;
  }
}


class_alias(GoogleAnalyticsAdminV1alphaAudienceDimensionOrMetricFilter::class, 'Google_Service_GoogleAnalyticsAdmin_GoogleAnalyticsAdminV1alphaAudienceDimensionOrMetricFilter');
