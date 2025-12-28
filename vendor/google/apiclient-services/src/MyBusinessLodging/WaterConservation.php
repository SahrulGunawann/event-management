<?php


namespace Google\Service\MyBusinessLodging;

class WaterConservation extends \Google\Model
{
  
  public const INDEPENDENT_ORGANIZATION_AUDITS_WATER_USE_EXCEPTION_EXCEPTION_UNSPECIFIED = 'EXCEPTION_UNSPECIFIED';
  
  public const INDEPENDENT_ORGANIZATION_AUDITS_WATER_USE_EXCEPTION_UNDER_CONSTRUCTION = 'UNDER_CONSTRUCTION';
  
  public const INDEPENDENT_ORGANIZATION_AUDITS_WATER_USE_EXCEPTION_DEPENDENT_ON_SEASON = 'DEPENDENT_ON_SEASON';
  
  public const INDEPENDENT_ORGANIZATION_AUDITS_WATER_USE_EXCEPTION_DEPENDENT_ON_DAY_OF_WEEK = 'DEPENDENT_ON_DAY_OF_WEEK';
  
  public const LINEN_REUSE_PROGRAM_EXCEPTION_EXCEPTION_UNSPECIFIED = 'EXCEPTION_UNSPECIFIED';
  
  public const LINEN_REUSE_PROGRAM_EXCEPTION_UNDER_CONSTRUCTION = 'UNDER_CONSTRUCTION';
  
  public const LINEN_REUSE_PROGRAM_EXCEPTION_DEPENDENT_ON_SEASON = 'DEPENDENT_ON_SEASON';
  
  public const LINEN_REUSE_PROGRAM_EXCEPTION_DEPENDENT_ON_DAY_OF_WEEK = 'DEPENDENT_ON_DAY_OF_WEEK';
  
  public const TOWEL_REUSE_PROGRAM_EXCEPTION_EXCEPTION_UNSPECIFIED = 'EXCEPTION_UNSPECIFIED';
  
  public const TOWEL_REUSE_PROGRAM_EXCEPTION_UNDER_CONSTRUCTION = 'UNDER_CONSTRUCTION';
  
  public const TOWEL_REUSE_PROGRAM_EXCEPTION_DEPENDENT_ON_SEASON = 'DEPENDENT_ON_SEASON';
  
  public const TOWEL_REUSE_PROGRAM_EXCEPTION_DEPENDENT_ON_DAY_OF_WEEK = 'DEPENDENT_ON_DAY_OF_WEEK';
  
  public const WATER_SAVING_SHOWERS_EXCEPTION_EXCEPTION_UNSPECIFIED = 'EXCEPTION_UNSPECIFIED';
  
  public const WATER_SAVING_SHOWERS_EXCEPTION_UNDER_CONSTRUCTION = 'UNDER_CONSTRUCTION';
  
  public const WATER_SAVING_SHOWERS_EXCEPTION_DEPENDENT_ON_SEASON = 'DEPENDENT_ON_SEASON';
  
  public const WATER_SAVING_SHOWERS_EXCEPTION_DEPENDENT_ON_DAY_OF_WEEK = 'DEPENDENT_ON_DAY_OF_WEEK';
  
  public const WATER_SAVING_SINKS_EXCEPTION_EXCEPTION_UNSPECIFIED = 'EXCEPTION_UNSPECIFIED';
  
  public const WATER_SAVING_SINKS_EXCEPTION_UNDER_CONSTRUCTION = 'UNDER_CONSTRUCTION';
  
  public const WATER_SAVING_SINKS_EXCEPTION_DEPENDENT_ON_SEASON = 'DEPENDENT_ON_SEASON';
  
  public const WATER_SAVING_SINKS_EXCEPTION_DEPENDENT_ON_DAY_OF_WEEK = 'DEPENDENT_ON_DAY_OF_WEEK';
  
  public const WATER_SAVING_TOILETS_EXCEPTION_EXCEPTION_UNSPECIFIED = 'EXCEPTION_UNSPECIFIED';
  
  public const WATER_SAVING_TOILETS_EXCEPTION_UNDER_CONSTRUCTION = 'UNDER_CONSTRUCTION';
  
  public const WATER_SAVING_TOILETS_EXCEPTION_DEPENDENT_ON_SEASON = 'DEPENDENT_ON_SEASON';
  
  public const WATER_SAVING_TOILETS_EXCEPTION_DEPENDENT_ON_DAY_OF_WEEK = 'DEPENDENT_ON_DAY_OF_WEEK';
  
  public $independentOrganizationAuditsWaterUse;
  
  public $independentOrganizationAuditsWaterUseException;
  
  public $linenReuseProgram;
  
  public $linenReuseProgramException;
  
  public $towelReuseProgram;
  
  public $towelReuseProgramException;
  
  public $waterSavingShowers;
  
  public $waterSavingShowersException;
  
  public $waterSavingSinks;
  
  public $waterSavingSinksException;
  
  public $waterSavingToilets;
  
  public $waterSavingToiletsException;

  
  public function setIndependentOrganizationAuditsWaterUse($independentOrganizationAuditsWaterUse)
  {
    $this->independentOrganizationAuditsWaterUse = $independentOrganizationAuditsWaterUse;
  }
  
  public function getIndependentOrganizationAuditsWaterUse()
  {
    return $this->independentOrganizationAuditsWaterUse;
  }
  
  public function setIndependentOrganizationAuditsWaterUseException($independentOrganizationAuditsWaterUseException)
  {
    $this->independentOrganizationAuditsWaterUseException = $independentOrganizationAuditsWaterUseException;
  }
  
  public function getIndependentOrganizationAuditsWaterUseException()
  {
    return $this->independentOrganizationAuditsWaterUseException;
  }
  
  public function setLinenReuseProgram($linenReuseProgram)
  {
    $this->linenReuseProgram = $linenReuseProgram;
  }
  
  public function getLinenReuseProgram()
  {
    return $this->linenReuseProgram;
  }
  
  public function setLinenReuseProgramException($linenReuseProgramException)
  {
    $this->linenReuseProgramException = $linenReuseProgramException;
  }
  
  public function getLinenReuseProgramException()
  {
    return $this->linenReuseProgramException;
  }
  
  public function setTowelReuseProgram($towelReuseProgram)
  {
    $this->towelReuseProgram = $towelReuseProgram;
  }
  
  public function getTowelReuseProgram()
  {
    return $this->towelReuseProgram;
  }
  
  public function setTowelReuseProgramException($towelReuseProgramException)
  {
    $this->towelReuseProgramException = $towelReuseProgramException;
  }
  
  public function getTowelReuseProgramException()
  {
    return $this->towelReuseProgramException;
  }
  
  public function setWaterSavingShowers($waterSavingShowers)
  {
    $this->waterSavingShowers = $waterSavingShowers;
  }
  
  public function getWaterSavingShowers()
  {
    return $this->waterSavingShowers;
  }
  
  public function setWaterSavingShowersException($waterSavingShowersException)
  {
    $this->waterSavingShowersException = $waterSavingShowersException;
  }
  
  public function getWaterSavingShowersException()
  {
    return $this->waterSavingShowersException;
  }
  
  public function setWaterSavingSinks($waterSavingSinks)
  {
    $this->waterSavingSinks = $waterSavingSinks;
  }
  
  public function getWaterSavingSinks()
  {
    return $this->waterSavingSinks;
  }
  
  public function setWaterSavingSinksException($waterSavingSinksException)
  {
    $this->waterSavingSinksException = $waterSavingSinksException;
  }
  
  public function getWaterSavingSinksException()
  {
    return $this->waterSavingSinksException;
  }
  
  public function setWaterSavingToilets($waterSavingToilets)
  {
    $this->waterSavingToilets = $waterSavingToilets;
  }
  
  public function getWaterSavingToilets()
  {
    return $this->waterSavingToilets;
  }
  
  public function setWaterSavingToiletsException($waterSavingToiletsException)
  {
    $this->waterSavingToiletsException = $waterSavingToiletsException;
  }
  
  public function getWaterSavingToiletsException()
  {
    return $this->waterSavingToiletsException;
  }
}


class_alias(WaterConservation::class, 'Google_Service_MyBusinessLodging_WaterConservation');
