<?php


namespace Google\Service\GoogleAnalyticsAdmin;

class GoogleAnalyticsAdminV1alphaAudienceFilterClause extends \Google\Model
{
  
  public $clauseType;
  protected $sequenceFilterType = GoogleAnalyticsAdminV1alphaAudienceSequenceFilter::class;
  protected $sequenceFilterDataType = '';
  protected $simpleFilterType = GoogleAnalyticsAdminV1alphaAudienceSimpleFilter::class;
  protected $simpleFilterDataType = '';

  
  public function setClauseType($clauseType)
  {
    $this->clauseType = $clauseType;
  }
  
  public function getClauseType()
  {
    return $this->clauseType;
  }
  
  public function setSequenceFilter(GoogleAnalyticsAdminV1alphaAudienceSequenceFilter $sequenceFilter)
  {
    $this->sequenceFilter = $sequenceFilter;
  }
  
  public function getSequenceFilter()
  {
    return $this->sequenceFilter;
  }
  
  public function setSimpleFilter(GoogleAnalyticsAdminV1alphaAudienceSimpleFilter $simpleFilter)
  {
    $this->simpleFilter = $simpleFilter;
  }
  
  public function getSimpleFilter()
  {
    return $this->simpleFilter;
  }
}


class_alias(GoogleAnalyticsAdminV1alphaAudienceFilterClause::class, 'Google_Service_GoogleAnalyticsAdmin_GoogleAnalyticsAdminV1alphaAudienceFilterClause');
