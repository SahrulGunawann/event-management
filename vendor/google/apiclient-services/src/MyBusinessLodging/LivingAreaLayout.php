<?php


namespace Google\Service\MyBusinessLodging;

class LivingAreaLayout extends \Google\Model
{
  
  public const BALCONY_EXCEPTION_EXCEPTION_UNSPECIFIED = 'EXCEPTION_UNSPECIFIED';
  
  public const BALCONY_EXCEPTION_UNDER_CONSTRUCTION = 'UNDER_CONSTRUCTION';
  
  public const BALCONY_EXCEPTION_DEPENDENT_ON_SEASON = 'DEPENDENT_ON_SEASON';
  
  public const BALCONY_EXCEPTION_DEPENDENT_ON_DAY_OF_WEEK = 'DEPENDENT_ON_DAY_OF_WEEK';
  
  public const LIVING_AREA_SQ_METERS_EXCEPTION_EXCEPTION_UNSPECIFIED = 'EXCEPTION_UNSPECIFIED';
  
  public const LIVING_AREA_SQ_METERS_EXCEPTION_UNDER_CONSTRUCTION = 'UNDER_CONSTRUCTION';
  
  public const LIVING_AREA_SQ_METERS_EXCEPTION_DEPENDENT_ON_SEASON = 'DEPENDENT_ON_SEASON';
  
  public const LIVING_AREA_SQ_METERS_EXCEPTION_DEPENDENT_ON_DAY_OF_WEEK = 'DEPENDENT_ON_DAY_OF_WEEK';
  
  public const LOFT_EXCEPTION_EXCEPTION_UNSPECIFIED = 'EXCEPTION_UNSPECIFIED';
  
  public const LOFT_EXCEPTION_UNDER_CONSTRUCTION = 'UNDER_CONSTRUCTION';
  
  public const LOFT_EXCEPTION_DEPENDENT_ON_SEASON = 'DEPENDENT_ON_SEASON';
  
  public const LOFT_EXCEPTION_DEPENDENT_ON_DAY_OF_WEEK = 'DEPENDENT_ON_DAY_OF_WEEK';
  
  public const NON_SMOKING_EXCEPTION_EXCEPTION_UNSPECIFIED = 'EXCEPTION_UNSPECIFIED';
  
  public const NON_SMOKING_EXCEPTION_UNDER_CONSTRUCTION = 'UNDER_CONSTRUCTION';
  
  public const NON_SMOKING_EXCEPTION_DEPENDENT_ON_SEASON = 'DEPENDENT_ON_SEASON';
  
  public const NON_SMOKING_EXCEPTION_DEPENDENT_ON_DAY_OF_WEEK = 'DEPENDENT_ON_DAY_OF_WEEK';
  
  public const PATIO_EXCEPTION_EXCEPTION_UNSPECIFIED = 'EXCEPTION_UNSPECIFIED';
  
  public const PATIO_EXCEPTION_UNDER_CONSTRUCTION = 'UNDER_CONSTRUCTION';
  
  public const PATIO_EXCEPTION_DEPENDENT_ON_SEASON = 'DEPENDENT_ON_SEASON';
  
  public const PATIO_EXCEPTION_DEPENDENT_ON_DAY_OF_WEEK = 'DEPENDENT_ON_DAY_OF_WEEK';
  
  public const STAIRS_EXCEPTION_EXCEPTION_UNSPECIFIED = 'EXCEPTION_UNSPECIFIED';
  
  public const STAIRS_EXCEPTION_UNDER_CONSTRUCTION = 'UNDER_CONSTRUCTION';
  
  public const STAIRS_EXCEPTION_DEPENDENT_ON_SEASON = 'DEPENDENT_ON_SEASON';
  
  public const STAIRS_EXCEPTION_DEPENDENT_ON_DAY_OF_WEEK = 'DEPENDENT_ON_DAY_OF_WEEK';
  
  public $balcony;
  
  public $balconyException;
  
  public $livingAreaSqMeters;
  
  public $livingAreaSqMetersException;
  
  public $loft;
  
  public $loftException;
  
  public $nonSmoking;
  
  public $nonSmokingException;
  
  public $patio;
  
  public $patioException;
  
  public $stairs;
  
  public $stairsException;

  
  public function setBalcony($balcony)
  {
    $this->balcony = $balcony;
  }
  
  public function getBalcony()
  {
    return $this->balcony;
  }
  
  public function setBalconyException($balconyException)
  {
    $this->balconyException = $balconyException;
  }
  
  public function getBalconyException()
  {
    return $this->balconyException;
  }
  
  public function setLivingAreaSqMeters($livingAreaSqMeters)
  {
    $this->livingAreaSqMeters = $livingAreaSqMeters;
  }
  
  public function getLivingAreaSqMeters()
  {
    return $this->livingAreaSqMeters;
  }
  
  public function setLivingAreaSqMetersException($livingAreaSqMetersException)
  {
    $this->livingAreaSqMetersException = $livingAreaSqMetersException;
  }
  
  public function getLivingAreaSqMetersException()
  {
    return $this->livingAreaSqMetersException;
  }
  
  public function setLoft($loft)
  {
    $this->loft = $loft;
  }
  
  public function getLoft()
  {
    return $this->loft;
  }
  
  public function setLoftException($loftException)
  {
    $this->loftException = $loftException;
  }
  
  public function getLoftException()
  {
    return $this->loftException;
  }
  
  public function setNonSmoking($nonSmoking)
  {
    $this->nonSmoking = $nonSmoking;
  }
  
  public function getNonSmoking()
  {
    return $this->nonSmoking;
  }
  
  public function setNonSmokingException($nonSmokingException)
  {
    $this->nonSmokingException = $nonSmokingException;
  }
  
  public function getNonSmokingException()
  {
    return $this->nonSmokingException;
  }
  
  public function setPatio($patio)
  {
    $this->patio = $patio;
  }
  
  public function getPatio()
  {
    return $this->patio;
  }
  
  public function setPatioException($patioException)
  {
    $this->patioException = $patioException;
  }
  
  public function getPatioException()
  {
    return $this->patioException;
  }
  
  public function setStairs($stairs)
  {
    $this->stairs = $stairs;
  }
  
  public function getStairs()
  {
    return $this->stairs;
  }
  
  public function setStairsException($stairsException)
  {
    $this->stairsException = $stairsException;
  }
  
  public function getStairsException()
  {
    return $this->stairsException;
  }
}


class_alias(LivingAreaLayout::class, 'Google_Service_MyBusinessLodging_LivingAreaLayout');
