<?php


namespace Google\Service\AdMob;

class MediationReportSpecDimensionFilter extends \Google\Model
{
  
  public const DIMENSION_DIMENSION_UNSPECIFIED = 'DIMENSION_UNSPECIFIED';
  
  public const DIMENSION_DATE = 'DATE';
  
  public const DIMENSION_MONTH = 'MONTH';
  
  public const DIMENSION_WEEK = 'WEEK';
  
  public const DIMENSION_AD_SOURCE = 'AD_SOURCE';
  
  public const DIMENSION_AD_SOURCE_INSTANCE = 'AD_SOURCE_INSTANCE';
  
  public const DIMENSION_AD_UNIT = 'AD_UNIT';
  
  public const DIMENSION_APP = 'APP';
  
  public const DIMENSION_MEDIATION_GROUP = 'MEDIATION_GROUP';
  
  public const DIMENSION_COUNTRY = 'COUNTRY';
  
  public const DIMENSION_FORMAT = 'FORMAT';
  
  public const DIMENSION_PLATFORM = 'PLATFORM';
  
  public const DIMENSION_MOBILE_OS_VERSION = 'MOBILE_OS_VERSION';
  
  public const DIMENSION_GMA_SDK_VERSION = 'GMA_SDK_VERSION';
  
  public const DIMENSION_APP_VERSION_NAME = 'APP_VERSION_NAME';
  
  public const DIMENSION_SERVING_RESTRICTION = 'SERVING_RESTRICTION';
  
  public $dimension;
  protected $matchesAnyType = StringList::class;
  protected $matchesAnyDataType = '';

  
  public function setDimension($dimension)
  {
    $this->dimension = $dimension;
  }
  
  public function getDimension()
  {
    return $this->dimension;
  }
  
  public function setMatchesAny(StringList $matchesAny)
  {
    $this->matchesAny = $matchesAny;
  }
  
  public function getMatchesAny()
  {
    return $this->matchesAny;
  }
}


class_alias(MediationReportSpecDimensionFilter::class, 'Google_Service_AdMob_MediationReportSpecDimensionFilter');
