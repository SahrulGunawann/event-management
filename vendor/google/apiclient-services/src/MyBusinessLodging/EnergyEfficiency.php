<?php


namespace Google\Service\MyBusinessLodging;

class EnergyEfficiency extends \Google\Model
{
  
  public const CARBON_FREE_ENERGY_SOURCES_EXCEPTION_EXCEPTION_UNSPECIFIED = 'EXCEPTION_UNSPECIFIED';
  
  public const CARBON_FREE_ENERGY_SOURCES_EXCEPTION_UNDER_CONSTRUCTION = 'UNDER_CONSTRUCTION';
  
  public const CARBON_FREE_ENERGY_SOURCES_EXCEPTION_DEPENDENT_ON_SEASON = 'DEPENDENT_ON_SEASON';
  
  public const CARBON_FREE_ENERGY_SOURCES_EXCEPTION_DEPENDENT_ON_DAY_OF_WEEK = 'DEPENDENT_ON_DAY_OF_WEEK';
  
  public const ENERGY_CONSERVATION_PROGRAM_EXCEPTION_EXCEPTION_UNSPECIFIED = 'EXCEPTION_UNSPECIFIED';
  
  public const ENERGY_CONSERVATION_PROGRAM_EXCEPTION_UNDER_CONSTRUCTION = 'UNDER_CONSTRUCTION';
  
  public const ENERGY_CONSERVATION_PROGRAM_EXCEPTION_DEPENDENT_ON_SEASON = 'DEPENDENT_ON_SEASON';
  
  public const ENERGY_CONSERVATION_PROGRAM_EXCEPTION_DEPENDENT_ON_DAY_OF_WEEK = 'DEPENDENT_ON_DAY_OF_WEEK';
  
  public const ENERGY_EFFICIENT_HEATING_AND_COOLING_SYSTEMS_EXCEPTION_EXCEPTION_UNSPECIFIED = 'EXCEPTION_UNSPECIFIED';
  
  public const ENERGY_EFFICIENT_HEATING_AND_COOLING_SYSTEMS_EXCEPTION_UNDER_CONSTRUCTION = 'UNDER_CONSTRUCTION';
  
  public const ENERGY_EFFICIENT_HEATING_AND_COOLING_SYSTEMS_EXCEPTION_DEPENDENT_ON_SEASON = 'DEPENDENT_ON_SEASON';
  
  public const ENERGY_EFFICIENT_HEATING_AND_COOLING_SYSTEMS_EXCEPTION_DEPENDENT_ON_DAY_OF_WEEK = 'DEPENDENT_ON_DAY_OF_WEEK';
  
  public const ENERGY_EFFICIENT_LIGHTING_EXCEPTION_EXCEPTION_UNSPECIFIED = 'EXCEPTION_UNSPECIFIED';
  
  public const ENERGY_EFFICIENT_LIGHTING_EXCEPTION_UNDER_CONSTRUCTION = 'UNDER_CONSTRUCTION';
  
  public const ENERGY_EFFICIENT_LIGHTING_EXCEPTION_DEPENDENT_ON_SEASON = 'DEPENDENT_ON_SEASON';
  
  public const ENERGY_EFFICIENT_LIGHTING_EXCEPTION_DEPENDENT_ON_DAY_OF_WEEK = 'DEPENDENT_ON_DAY_OF_WEEK';
  
  public const ENERGY_SAVING_THERMOSTATS_EXCEPTION_EXCEPTION_UNSPECIFIED = 'EXCEPTION_UNSPECIFIED';
  
  public const ENERGY_SAVING_THERMOSTATS_EXCEPTION_UNDER_CONSTRUCTION = 'UNDER_CONSTRUCTION';
  
  public const ENERGY_SAVING_THERMOSTATS_EXCEPTION_DEPENDENT_ON_SEASON = 'DEPENDENT_ON_SEASON';
  
  public const ENERGY_SAVING_THERMOSTATS_EXCEPTION_DEPENDENT_ON_DAY_OF_WEEK = 'DEPENDENT_ON_DAY_OF_WEEK';
  
  public const GREEN_BUILDING_DESIGN_EXCEPTION_EXCEPTION_UNSPECIFIED = 'EXCEPTION_UNSPECIFIED';
  
  public const GREEN_BUILDING_DESIGN_EXCEPTION_UNDER_CONSTRUCTION = 'UNDER_CONSTRUCTION';
  
  public const GREEN_BUILDING_DESIGN_EXCEPTION_DEPENDENT_ON_SEASON = 'DEPENDENT_ON_SEASON';
  
  public const GREEN_BUILDING_DESIGN_EXCEPTION_DEPENDENT_ON_DAY_OF_WEEK = 'DEPENDENT_ON_DAY_OF_WEEK';
  
  public const INDEPENDENT_ORGANIZATION_AUDITS_ENERGY_USE_EXCEPTION_EXCEPTION_UNSPECIFIED = 'EXCEPTION_UNSPECIFIED';
  
  public const INDEPENDENT_ORGANIZATION_AUDITS_ENERGY_USE_EXCEPTION_UNDER_CONSTRUCTION = 'UNDER_CONSTRUCTION';
  
  public const INDEPENDENT_ORGANIZATION_AUDITS_ENERGY_USE_EXCEPTION_DEPENDENT_ON_SEASON = 'DEPENDENT_ON_SEASON';
  
  public const INDEPENDENT_ORGANIZATION_AUDITS_ENERGY_USE_EXCEPTION_DEPENDENT_ON_DAY_OF_WEEK = 'DEPENDENT_ON_DAY_OF_WEEK';
  
  public $carbonFreeEnergySources;
  
  public $carbonFreeEnergySourcesException;
  
  public $energyConservationProgram;
  
  public $energyConservationProgramException;
  
  public $energyEfficientHeatingAndCoolingSystems;
  
  public $energyEfficientHeatingAndCoolingSystemsException;
  
  public $energyEfficientLighting;
  
  public $energyEfficientLightingException;
  
  public $energySavingThermostats;
  
  public $energySavingThermostatsException;
  
  public $greenBuildingDesign;
  
  public $greenBuildingDesignException;
  
  public $independentOrganizationAuditsEnergyUse;
  
  public $independentOrganizationAuditsEnergyUseException;

  
  public function setCarbonFreeEnergySources($carbonFreeEnergySources)
  {
    $this->carbonFreeEnergySources = $carbonFreeEnergySources;
  }
  
  public function getCarbonFreeEnergySources()
  {
    return $this->carbonFreeEnergySources;
  }
  
  public function setCarbonFreeEnergySourcesException($carbonFreeEnergySourcesException)
  {
    $this->carbonFreeEnergySourcesException = $carbonFreeEnergySourcesException;
  }
  
  public function getCarbonFreeEnergySourcesException()
  {
    return $this->carbonFreeEnergySourcesException;
  }
  
  public function setEnergyConservationProgram($energyConservationProgram)
  {
    $this->energyConservationProgram = $energyConservationProgram;
  }
  
  public function getEnergyConservationProgram()
  {
    return $this->energyConservationProgram;
  }
  
  public function setEnergyConservationProgramException($energyConservationProgramException)
  {
    $this->energyConservationProgramException = $energyConservationProgramException;
  }
  
  public function getEnergyConservationProgramException()
  {
    return $this->energyConservationProgramException;
  }
  
  public function setEnergyEfficientHeatingAndCoolingSystems($energyEfficientHeatingAndCoolingSystems)
  {
    $this->energyEfficientHeatingAndCoolingSystems = $energyEfficientHeatingAndCoolingSystems;
  }
  
  public function getEnergyEfficientHeatingAndCoolingSystems()
  {
    return $this->energyEfficientHeatingAndCoolingSystems;
  }
  
  public function setEnergyEfficientHeatingAndCoolingSystemsException($energyEfficientHeatingAndCoolingSystemsException)
  {
    $this->energyEfficientHeatingAndCoolingSystemsException = $energyEfficientHeatingAndCoolingSystemsException;
  }
  
  public function getEnergyEfficientHeatingAndCoolingSystemsException()
  {
    return $this->energyEfficientHeatingAndCoolingSystemsException;
  }
  
  public function setEnergyEfficientLighting($energyEfficientLighting)
  {
    $this->energyEfficientLighting = $energyEfficientLighting;
  }
  
  public function getEnergyEfficientLighting()
  {
    return $this->energyEfficientLighting;
  }
  
  public function setEnergyEfficientLightingException($energyEfficientLightingException)
  {
    $this->energyEfficientLightingException = $energyEfficientLightingException;
  }
  
  public function getEnergyEfficientLightingException()
  {
    return $this->energyEfficientLightingException;
  }
  
  public function setEnergySavingThermostats($energySavingThermostats)
  {
    $this->energySavingThermostats = $energySavingThermostats;
  }
  
  public function getEnergySavingThermostats()
  {
    return $this->energySavingThermostats;
  }
  
  public function setEnergySavingThermostatsException($energySavingThermostatsException)
  {
    $this->energySavingThermostatsException = $energySavingThermostatsException;
  }
  
  public function getEnergySavingThermostatsException()
  {
    return $this->energySavingThermostatsException;
  }
  
  public function setGreenBuildingDesign($greenBuildingDesign)
  {
    $this->greenBuildingDesign = $greenBuildingDesign;
  }
  
  public function getGreenBuildingDesign()
  {
    return $this->greenBuildingDesign;
  }
  
  public function setGreenBuildingDesignException($greenBuildingDesignException)
  {
    $this->greenBuildingDesignException = $greenBuildingDesignException;
  }
  
  public function getGreenBuildingDesignException()
  {
    return $this->greenBuildingDesignException;
  }
  
  public function setIndependentOrganizationAuditsEnergyUse($independentOrganizationAuditsEnergyUse)
  {
    $this->independentOrganizationAuditsEnergyUse = $independentOrganizationAuditsEnergyUse;
  }
  
  public function getIndependentOrganizationAuditsEnergyUse()
  {
    return $this->independentOrganizationAuditsEnergyUse;
  }
  
  public function setIndependentOrganizationAuditsEnergyUseException($independentOrganizationAuditsEnergyUseException)
  {
    $this->independentOrganizationAuditsEnergyUseException = $independentOrganizationAuditsEnergyUseException;
  }
  
  public function getIndependentOrganizationAuditsEnergyUseException()
  {
    return $this->independentOrganizationAuditsEnergyUseException;
  }
}


class_alias(EnergyEfficiency::class, 'Google_Service_MyBusinessLodging_EnergyEfficiency');
