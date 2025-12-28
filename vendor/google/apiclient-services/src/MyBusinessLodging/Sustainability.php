<?php


namespace Google\Service\MyBusinessLodging;

class Sustainability extends \Google\Model
{
  protected $energyEfficiencyType = EnergyEfficiency::class;
  protected $energyEfficiencyDataType = '';
  protected $sustainabilityCertificationsType = SustainabilityCertifications::class;
  protected $sustainabilityCertificationsDataType = '';
  protected $sustainableSourcingType = SustainableSourcing::class;
  protected $sustainableSourcingDataType = '';
  protected $wasteReductionType = WasteReduction::class;
  protected $wasteReductionDataType = '';
  protected $waterConservationType = WaterConservation::class;
  protected $waterConservationDataType = '';

  
  public function setEnergyEfficiency(EnergyEfficiency $energyEfficiency)
  {
    $this->energyEfficiency = $energyEfficiency;
  }
  
  public function getEnergyEfficiency()
  {
    return $this->energyEfficiency;
  }
  
  public function setSustainabilityCertifications(SustainabilityCertifications $sustainabilityCertifications)
  {
    $this->sustainabilityCertifications = $sustainabilityCertifications;
  }
  
  public function getSustainabilityCertifications()
  {
    return $this->sustainabilityCertifications;
  }
  
  public function setSustainableSourcing(SustainableSourcing $sustainableSourcing)
  {
    $this->sustainableSourcing = $sustainableSourcing;
  }
  
  public function getSustainableSourcing()
  {
    return $this->sustainableSourcing;
  }
  
  public function setWasteReduction(WasteReduction $wasteReduction)
  {
    $this->wasteReduction = $wasteReduction;
  }
  
  public function getWasteReduction()
  {
    return $this->wasteReduction;
  }
  
  public function setWaterConservation(WaterConservation $waterConservation)
  {
    $this->waterConservation = $waterConservation;
  }
  
  public function getWaterConservation()
  {
    return $this->waterConservation;
  }
}


class_alias(Sustainability::class, 'Google_Service_MyBusinessLodging_Sustainability');
