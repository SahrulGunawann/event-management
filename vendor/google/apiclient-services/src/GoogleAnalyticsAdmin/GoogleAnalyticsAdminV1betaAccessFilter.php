<?php


namespace Google\Service\GoogleAnalyticsAdmin;

class GoogleAnalyticsAdminV1betaAccessFilter extends \Google\Model
{
  protected $betweenFilterType = GoogleAnalyticsAdminV1betaAccessBetweenFilter::class;
  protected $betweenFilterDataType = '';
  
  public $fieldName;
  protected $inListFilterType = GoogleAnalyticsAdminV1betaAccessInListFilter::class;
  protected $inListFilterDataType = '';
  protected $numericFilterType = GoogleAnalyticsAdminV1betaAccessNumericFilter::class;
  protected $numericFilterDataType = '';
  protected $stringFilterType = GoogleAnalyticsAdminV1betaAccessStringFilter::class;
  protected $stringFilterDataType = '';

  
  public function setBetweenFilter(GoogleAnalyticsAdminV1betaAccessBetweenFilter $betweenFilter)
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
  
  public function setInListFilter(GoogleAnalyticsAdminV1betaAccessInListFilter $inListFilter)
  {
    $this->inListFilter = $inListFilter;
  }
  
  public function getInListFilter()
  {
    return $this->inListFilter;
  }
  
  public function setNumericFilter(GoogleAnalyticsAdminV1betaAccessNumericFilter $numericFilter)
  {
    $this->numericFilter = $numericFilter;
  }
  
  public function getNumericFilter()
  {
    return $this->numericFilter;
  }
  
  public function setStringFilter(GoogleAnalyticsAdminV1betaAccessStringFilter $stringFilter)
  {
    $this->stringFilter = $stringFilter;
  }
  
  public function getStringFilter()
  {
    return $this->stringFilter;
  }
}


class_alias(GoogleAnalyticsAdminV1betaAccessFilter::class, 'Google_Service_GoogleAnalyticsAdmin_GoogleAnalyticsAdminV1betaAccessFilter');
