<?php


namespace Google\Service\GoogleAnalyticsAdmin;

class GoogleAnalyticsAdminV1alphaAccessFilter extends \Google\Model
{
  protected $betweenFilterType = GoogleAnalyticsAdminV1alphaAccessBetweenFilter::class;
  protected $betweenFilterDataType = '';
  
  public $fieldName;
  protected $inListFilterType = GoogleAnalyticsAdminV1alphaAccessInListFilter::class;
  protected $inListFilterDataType = '';
  protected $numericFilterType = GoogleAnalyticsAdminV1alphaAccessNumericFilter::class;
  protected $numericFilterDataType = '';
  protected $stringFilterType = GoogleAnalyticsAdminV1alphaAccessStringFilter::class;
  protected $stringFilterDataType = '';

  
  public function setBetweenFilter(GoogleAnalyticsAdminV1alphaAccessBetweenFilter $betweenFilter)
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
  
  public function setInListFilter(GoogleAnalyticsAdminV1alphaAccessInListFilter $inListFilter)
  {
    $this->inListFilter = $inListFilter;
  }
  
  public function getInListFilter()
  {
    return $this->inListFilter;
  }
  
  public function setNumericFilter(GoogleAnalyticsAdminV1alphaAccessNumericFilter $numericFilter)
  {
    $this->numericFilter = $numericFilter;
  }
  
  public function getNumericFilter()
  {
    return $this->numericFilter;
  }
  
  public function setStringFilter(GoogleAnalyticsAdminV1alphaAccessStringFilter $stringFilter)
  {
    $this->stringFilter = $stringFilter;
  }
  
  public function getStringFilter()
  {
    return $this->stringFilter;
  }
}


class_alias(GoogleAnalyticsAdminV1alphaAccessFilter::class, 'Google_Service_GoogleAnalyticsAdmin_GoogleAnalyticsAdminV1alphaAccessFilter');
