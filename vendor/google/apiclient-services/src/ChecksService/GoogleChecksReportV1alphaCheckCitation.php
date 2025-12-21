<?php


namespace Google\Service\ChecksService;

class GoogleChecksReportV1alphaCheckCitation extends \Google\Model
{
  
  public const TYPE_CITATION_TYPE_UNSPECIFIED = 'CITATION_TYPE_UNSPECIFIED';
  
  public const TYPE_COPPA = 'COPPA';
  
  public const TYPE_GDPR = 'GDPR';
  
  public const TYPE_FERPA = 'FERPA';
  
  public const TYPE_CAL_OPPA = 'CAL_OPPA';
  
  public const TYPE_CCPA = 'CCPA';
  
  public const TYPE_SOPIPA = 'SOPIPA';
  
  public const TYPE_LGPD = 'LGPD';
  
  public const TYPE_CPRA = 'CPRA';
  
  public const TYPE_VCDPA = 'VCDPA';
  
  public const TYPE_GOOGLE_PLAY_POLICY = 'GOOGLE_PLAY_POLICY';
  
  public const TYPE_APP_STORE_POLICY = 'APP_STORE_POLICY';
  
  public const TYPE_CPA = 'CPA';
  
  public const TYPE_CTDPA = 'CTDPA';
  
  public const TYPE_UCPA = 'UCPA';
  
  public const TYPE_PIPEDA = 'PIPEDA';
  
  public const TYPE_ALBERTA_PIPA = 'ALBERTA_PIPA';
  
  public const TYPE_QUEBEC_ACT = 'QUEBEC_ACT';
  
  public const TYPE_QUEBEC_BILL_64 = 'QUEBEC_BILL_64';
  
  public const TYPE_CHINA_PIPL = 'CHINA_PIPL';
  
  public const TYPE_SOUTH_KOREA_PIPA = 'SOUTH_KOREA_PIPA';
  
  public const TYPE_SOUTH_AFRICA_POPIA = 'SOUTH_AFRICA_POPIA';
  
  public const TYPE_JAPAN_APPI = 'JAPAN_APPI';
  
  public const TYPE_INDIA_DPDPA = 'INDIA_DPDPA';
  
  public const TYPE_OCPA = 'OCPA';
  
  public const TYPE_TDPSA = 'TDPSA';
  
  public const TYPE_MCDPA = 'MCDPA';
  
  public $type;

  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
}


class_alias(GoogleChecksReportV1alphaCheckCitation::class, 'Google_Service_ChecksService_GoogleChecksReportV1alphaCheckCitation');
