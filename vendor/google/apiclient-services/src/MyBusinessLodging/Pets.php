<?php


namespace Google\Service\MyBusinessLodging;

class Pets extends \Google\Model
{
  
  public const CATS_ALLOWED_EXCEPTION_EXCEPTION_UNSPECIFIED = 'EXCEPTION_UNSPECIFIED';
  
  public const CATS_ALLOWED_EXCEPTION_UNDER_CONSTRUCTION = 'UNDER_CONSTRUCTION';
  
  public const CATS_ALLOWED_EXCEPTION_DEPENDENT_ON_SEASON = 'DEPENDENT_ON_SEASON';
  
  public const CATS_ALLOWED_EXCEPTION_DEPENDENT_ON_DAY_OF_WEEK = 'DEPENDENT_ON_DAY_OF_WEEK';
  
  public const DOGS_ALLOWED_EXCEPTION_EXCEPTION_UNSPECIFIED = 'EXCEPTION_UNSPECIFIED';
  
  public const DOGS_ALLOWED_EXCEPTION_UNDER_CONSTRUCTION = 'UNDER_CONSTRUCTION';
  
  public const DOGS_ALLOWED_EXCEPTION_DEPENDENT_ON_SEASON = 'DEPENDENT_ON_SEASON';
  
  public const DOGS_ALLOWED_EXCEPTION_DEPENDENT_ON_DAY_OF_WEEK = 'DEPENDENT_ON_DAY_OF_WEEK';
  
  public const PETS_ALLOWED_EXCEPTION_EXCEPTION_UNSPECIFIED = 'EXCEPTION_UNSPECIFIED';
  
  public const PETS_ALLOWED_EXCEPTION_UNDER_CONSTRUCTION = 'UNDER_CONSTRUCTION';
  
  public const PETS_ALLOWED_EXCEPTION_DEPENDENT_ON_SEASON = 'DEPENDENT_ON_SEASON';
  
  public const PETS_ALLOWED_EXCEPTION_DEPENDENT_ON_DAY_OF_WEEK = 'DEPENDENT_ON_DAY_OF_WEEK';
  
  public const PETS_ALLOWED_FREE_EXCEPTION_EXCEPTION_UNSPECIFIED = 'EXCEPTION_UNSPECIFIED';
  
  public const PETS_ALLOWED_FREE_EXCEPTION_UNDER_CONSTRUCTION = 'UNDER_CONSTRUCTION';
  
  public const PETS_ALLOWED_FREE_EXCEPTION_DEPENDENT_ON_SEASON = 'DEPENDENT_ON_SEASON';
  
  public const PETS_ALLOWED_FREE_EXCEPTION_DEPENDENT_ON_DAY_OF_WEEK = 'DEPENDENT_ON_DAY_OF_WEEK';
  
  public $catsAllowed;
  
  public $catsAllowedException;
  
  public $dogsAllowed;
  
  public $dogsAllowedException;
  
  public $petsAllowed;
  
  public $petsAllowedException;
  
  public $petsAllowedFree;
  
  public $petsAllowedFreeException;

  
  public function setCatsAllowed($catsAllowed)
  {
    $this->catsAllowed = $catsAllowed;
  }
  
  public function getCatsAllowed()
  {
    return $this->catsAllowed;
  }
  
  public function setCatsAllowedException($catsAllowedException)
  {
    $this->catsAllowedException = $catsAllowedException;
  }
  
  public function getCatsAllowedException()
  {
    return $this->catsAllowedException;
  }
  
  public function setDogsAllowed($dogsAllowed)
  {
    $this->dogsAllowed = $dogsAllowed;
  }
  
  public function getDogsAllowed()
  {
    return $this->dogsAllowed;
  }
  
  public function setDogsAllowedException($dogsAllowedException)
  {
    $this->dogsAllowedException = $dogsAllowedException;
  }
  
  public function getDogsAllowedException()
  {
    return $this->dogsAllowedException;
  }
  
  public function setPetsAllowed($petsAllowed)
  {
    $this->petsAllowed = $petsAllowed;
  }
  
  public function getPetsAllowed()
  {
    return $this->petsAllowed;
  }
  
  public function setPetsAllowedException($petsAllowedException)
  {
    $this->petsAllowedException = $petsAllowedException;
  }
  
  public function getPetsAllowedException()
  {
    return $this->petsAllowedException;
  }
  
  public function setPetsAllowedFree($petsAllowedFree)
  {
    $this->petsAllowedFree = $petsAllowedFree;
  }
  
  public function getPetsAllowedFree()
  {
    return $this->petsAllowedFree;
  }
  
  public function setPetsAllowedFreeException($petsAllowedFreeException)
  {
    $this->petsAllowedFreeException = $petsAllowedFreeException;
  }
  
  public function getPetsAllowedFreeException()
  {
    return $this->petsAllowedFreeException;
  }
}


class_alias(Pets::class, 'Google_Service_MyBusinessLodging_Pets');
