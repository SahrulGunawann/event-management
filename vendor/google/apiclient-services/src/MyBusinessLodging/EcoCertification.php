<?php


namespace Google\Service\MyBusinessLodging;

class EcoCertification extends \Google\Model
{
  
  public const AWARDED_EXCEPTION_EXCEPTION_UNSPECIFIED = 'EXCEPTION_UNSPECIFIED';
  
  public const AWARDED_EXCEPTION_UNDER_CONSTRUCTION = 'UNDER_CONSTRUCTION';
  
  public const AWARDED_EXCEPTION_DEPENDENT_ON_SEASON = 'DEPENDENT_ON_SEASON';
  
  public const AWARDED_EXCEPTION_DEPENDENT_ON_DAY_OF_WEEK = 'DEPENDENT_ON_DAY_OF_WEEK';
  
  public const ECO_CERTIFICATE_ECO_CERTIFICATE_UNSPECIFIED = 'ECO_CERTIFICATE_UNSPECIFIED';
  
  public const ECO_CERTIFICATE_ISO14001 = 'ISO14001';
  
  public const ECO_CERTIFICATE_ISO50001 = 'ISO50001';
  
  public const ECO_CERTIFICATE_ASIAN_ECOTOURISM = 'ASIAN_ECOTOURISM';
  
  public const ECO_CERTIFICATE_BIOSPHERE_RESPOSNIBLE_TOURISM = 'BIOSPHERE_RESPOSNIBLE_TOURISM';
  
  public const ECO_CERTIFICATE_BUREAU_VERITAS = 'BUREAU_VERITAS';
  
  public const ECO_CERTIFICATE_CONTROL_UNION = 'CONTROL_UNION';
  
  public const ECO_CERTIFICATE_EARTHCHECK = 'EARTHCHECK';
  
  public const ECO_CERTIFICATE_ECO_CERTIFICATION_MALTA = 'ECO_CERTIFICATION_MALTA';
  
  public const ECO_CERTIFICATE_ECOTOURISM_AUSTRALIAS_ECO = 'ECOTOURISM_AUSTRALIAS_ECO';
  
  public const ECO_CERTIFICATE_GREAT_GREEN_DEAL = 'GREAT_GREEN_DEAL';
  
  public const ECO_CERTIFICATE_GREEN_GLOBE = 'GREEN_GLOBE';
  
  public const ECO_CERTIFICATE_GREEN_GROWTH2050 = 'GREEN_GROWTH2050';
  
  public const ECO_CERTIFICATE_GREEN_KEY = 'GREEN_KEY';
  
  public const ECO_CERTIFICATE_GREEN_KEY_ECO_RATING = 'GREEN_KEY_ECO_RATING';
  
  public const ECO_CERTIFICATE_GREEN_SEAL = 'GREEN_SEAL';
  
  public const ECO_CERTIFICATE_GREEN_STAR = 'GREEN_STAR';
  
  public const ECO_CERTIFICATE_GREEN_TOURISM_ACTIVE = 'GREEN_TOURISM_ACTIVE';
  
  public const ECO_CERTIFICATE_HILTON_LIGHTSTAY = 'HILTON_LIGHTSTAY';
  
  public const ECO_CERTIFICATE_HOSTELLING_INTERNATIONALS_QUALITY_AND_SUSTAINABILITY = 'HOSTELLING_INTERNATIONALS_QUALITY_AND_SUSTAINABILITY';
  
  public const ECO_CERTIFICATE_HOTELES_MAS_VERDES = 'HOTELES_MAS_VERDES';
  
  public const ECO_CERTIFICATE_NORDIC_SWAN_ECOLABEL = 'NORDIC_SWAN_ECOLABEL';
  
  public const ECO_CERTIFICATE_PREFERRED_BY_NATURE_SUSTAINABLE_TOURISM = 'PREFERRED_BY_NATURE_SUSTAINABLE_TOURISM';
  
  public const ECO_CERTIFICATE_SUSTAINABLE_TRAVEL_IRELAND = 'SUSTAINABLE_TRAVEL_IRELAND';
  
  public const ECO_CERTIFICATE_TOF_TIGERS_INITITIVES_PUG = 'TOF_TIGERS_INITITIVES_PUG';
  
  public const ECO_CERTIFICATE_TRAVELIFE = 'TRAVELIFE';
  
  public const ECO_CERTIFICATE_UNITED_CERTIFICATION_SYSTEMS_LIMITED = 'UNITED_CERTIFICATION_SYSTEMS_LIMITED';
  
  public const ECO_CERTIFICATE_VIREO_SRL = 'VIREO_SRL';
  
  public $awarded;
  
  public $awardedException;
  
  public $ecoCertificate;

  
  public function setAwarded($awarded)
  {
    $this->awarded = $awarded;
  }
  
  public function getAwarded()
  {
    return $this->awarded;
  }
  
  public function setAwardedException($awardedException)
  {
    $this->awardedException = $awardedException;
  }
  
  public function getAwardedException()
  {
    return $this->awardedException;
  }
  
  public function setEcoCertificate($ecoCertificate)
  {
    $this->ecoCertificate = $ecoCertificate;
  }
  
  public function getEcoCertificate()
  {
    return $this->ecoCertificate;
  }
}


class_alias(EcoCertification::class, 'Google_Service_MyBusinessLodging_EcoCertification');
