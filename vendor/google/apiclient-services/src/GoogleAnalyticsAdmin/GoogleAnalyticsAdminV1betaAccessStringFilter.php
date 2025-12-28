<?php


namespace Google\Service\GoogleAnalyticsAdmin;

class GoogleAnalyticsAdminV1betaAccessStringFilter extends \Google\Model
{
  
  public const MATCH_TYPE_MATCH_TYPE_UNSPECIFIED = 'MATCH_TYPE_UNSPECIFIED';
  
  public const MATCH_TYPE_EXACT = 'EXACT';
  
  public const MATCH_TYPE_BEGINS_WITH = 'BEGINS_WITH';
  
  public const MATCH_TYPE_ENDS_WITH = 'ENDS_WITH';
  
  public const MATCH_TYPE_CONTAINS = 'CONTAINS';
  
  public const MATCH_TYPE_FULL_REGEXP = 'FULL_REGEXP';
  
  public const MATCH_TYPE_PARTIAL_REGEXP = 'PARTIAL_REGEXP';
  
  public $caseSensitive;
  
  public $matchType;
  
  public $value;

  
  public function setCaseSensitive($caseSensitive)
  {
    $this->caseSensitive = $caseSensitive;
  }
  
  public function getCaseSensitive()
  {
    return $this->caseSensitive;
  }
  
  public function setMatchType($matchType)
  {
    $this->matchType = $matchType;
  }
  
  public function getMatchType()
  {
    return $this->matchType;
  }
  
  public function setValue($value)
  {
    $this->value = $value;
  }
  
  public function getValue()
  {
    return $this->value;
  }
}


class_alias(GoogleAnalyticsAdminV1betaAccessStringFilter::class, 'Google_Service_GoogleAnalyticsAdmin_GoogleAnalyticsAdminV1betaAccessStringFilter');
