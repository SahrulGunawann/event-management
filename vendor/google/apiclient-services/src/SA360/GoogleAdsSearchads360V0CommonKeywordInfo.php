<?php


namespace Google\Service\SA360;

class GoogleAdsSearchads360V0CommonKeywordInfo extends \Google\Model
{
  
  public const MATCH_TYPE_UNSPECIFIED = 'UNSPECIFIED';
  
  public const MATCH_TYPE_UNKNOWN = 'UNKNOWN';
  
  public const MATCH_TYPE_EXACT = 'EXACT';
  
  public const MATCH_TYPE_PHRASE = 'PHRASE';
  
  public const MATCH_TYPE_BROAD = 'BROAD';
  
  public $matchType;
  
  public $text;

  
  public function setMatchType($matchType)
  {
    $this->matchType = $matchType;
  }
  
  public function getMatchType()
  {
    return $this->matchType;
  }
  
  public function setText($text)
  {
    $this->text = $text;
  }
  
  public function getText()
  {
    return $this->text;
  }
}


class_alias(GoogleAdsSearchads360V0CommonKeywordInfo::class, 'Google_Service_SA360_GoogleAdsSearchads360V0CommonKeywordInfo');
