<?php


namespace Google\Service\MyBusinessLodging;

class SustainabilityCertifications extends \Google\Collection
{
  
  public const BREEAM_CERTIFICATION_BREEAM_CERTIFICATION_UNSPECIFIED = 'BREEAM_CERTIFICATION_UNSPECIFIED';
  
  public const BREEAM_CERTIFICATION_NO_BREEAM_CERTIFICATION = 'NO_BREEAM_CERTIFICATION';
  
  public const BREEAM_CERTIFICATION_BREEAM_PASS = 'BREEAM_PASS';
  
  public const BREEAM_CERTIFICATION_BREEAM_GOOD = 'BREEAM_GOOD';
  
  public const BREEAM_CERTIFICATION_BREEAM_VERY_GOOD = 'BREEAM_VERY_GOOD';
  
  public const BREEAM_CERTIFICATION_BREEAM_EXCELLENT = 'BREEAM_EXCELLENT';
  
  public const BREEAM_CERTIFICATION_BREEAM_OUTSTANDING = 'BREEAM_OUTSTANDING';
  
  public const BREEAM_CERTIFICATION_EXCEPTION_EXCEPTION_UNSPECIFIED = 'EXCEPTION_UNSPECIFIED';
  
  public const BREEAM_CERTIFICATION_EXCEPTION_UNDER_CONSTRUCTION = 'UNDER_CONSTRUCTION';
  
  public const BREEAM_CERTIFICATION_EXCEPTION_DEPENDENT_ON_SEASON = 'DEPENDENT_ON_SEASON';
  
  public const BREEAM_CERTIFICATION_EXCEPTION_DEPENDENT_ON_DAY_OF_WEEK = 'DEPENDENT_ON_DAY_OF_WEEK';
  
  public const LEED_CERTIFICATION_LEED_CERTIFICATION_UNSPECIFIED = 'LEED_CERTIFICATION_UNSPECIFIED';
  
  public const LEED_CERTIFICATION_NO_LEED_CERTIFICATION = 'NO_LEED_CERTIFICATION';
  
  public const LEED_CERTIFICATION_LEED_CERTIFIED = 'LEED_CERTIFIED';
  
  public const LEED_CERTIFICATION_LEED_SILVER = 'LEED_SILVER';
  
  public const LEED_CERTIFICATION_LEED_GOLD = 'LEED_GOLD';
  
  public const LEED_CERTIFICATION_LEED_PLATINUM = 'LEED_PLATINUM';
  
  public const LEED_CERTIFICATION_EXCEPTION_EXCEPTION_UNSPECIFIED = 'EXCEPTION_UNSPECIFIED';
  
  public const LEED_CERTIFICATION_EXCEPTION_UNDER_CONSTRUCTION = 'UNDER_CONSTRUCTION';
  
  public const LEED_CERTIFICATION_EXCEPTION_DEPENDENT_ON_SEASON = 'DEPENDENT_ON_SEASON';
  
  public const LEED_CERTIFICATION_EXCEPTION_DEPENDENT_ON_DAY_OF_WEEK = 'DEPENDENT_ON_DAY_OF_WEEK';
  protected $collection_key = 'ecoCertifications';
  
  public $breeamCertification;
  
  public $breeamCertificationException;
  protected $ecoCertificationsType = EcoCertification::class;
  protected $ecoCertificationsDataType = 'array';
  
  public $leedCertification;
  
  public $leedCertificationException;

  
  public function setBreeamCertification($breeamCertification)
  {
    $this->breeamCertification = $breeamCertification;
  }
  
  public function getBreeamCertification()
  {
    return $this->breeamCertification;
  }
  
  public function setBreeamCertificationException($breeamCertificationException)
  {
    $this->breeamCertificationException = $breeamCertificationException;
  }
  
  public function getBreeamCertificationException()
  {
    return $this->breeamCertificationException;
  }
  
  public function setEcoCertifications($ecoCertifications)
  {
    $this->ecoCertifications = $ecoCertifications;
  }
  
  public function getEcoCertifications()
  {
    return $this->ecoCertifications;
  }
  
  public function setLeedCertification($leedCertification)
  {
    $this->leedCertification = $leedCertification;
  }
  
  public function getLeedCertification()
  {
    return $this->leedCertification;
  }
  
  public function setLeedCertificationException($leedCertificationException)
  {
    $this->leedCertificationException = $leedCertificationException;
  }
  
  public function getLeedCertificationException()
  {
    return $this->leedCertificationException;
  }
}


class_alias(SustainabilityCertifications::class, 'Google_Service_MyBusinessLodging_SustainabilityCertifications');
