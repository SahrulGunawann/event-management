<?php


namespace Google\Service\SASPortalTesting;

class SasPortalDeviceMetadata extends \Google\Model
{
  
  public $antennaModel;
  
  public $commonChannelGroup;
  
  public $interferenceCoordinationGroup;
  
  public $nrqzValidated;
  protected $nrqzValidationType = SasPortalNrqzValidation::class;
  protected $nrqzValidationDataType = '';

  
  public function setAntennaModel($antennaModel)
  {
    $this->antennaModel = $antennaModel;
  }
  
  public function getAntennaModel()
  {
    return $this->antennaModel;
  }
  
  public function setCommonChannelGroup($commonChannelGroup)
  {
    $this->commonChannelGroup = $commonChannelGroup;
  }
  
  public function getCommonChannelGroup()
  {
    return $this->commonChannelGroup;
  }
  
  public function setInterferenceCoordinationGroup($interferenceCoordinationGroup)
  {
    $this->interferenceCoordinationGroup = $interferenceCoordinationGroup;
  }
  
  public function getInterferenceCoordinationGroup()
  {
    return $this->interferenceCoordinationGroup;
  }
  
  public function setNrqzValidated($nrqzValidated)
  {
    $this->nrqzValidated = $nrqzValidated;
  }
  
  public function getNrqzValidated()
  {
    return $this->nrqzValidated;
  }
  
  public function setNrqzValidation(SasPortalNrqzValidation $nrqzValidation)
  {
    $this->nrqzValidation = $nrqzValidation;
  }
  
  public function getNrqzValidation()
  {
    return $this->nrqzValidation;
  }
}


class_alias(SasPortalDeviceMetadata::class, 'Google_Service_SASPortalTesting_SasPortalDeviceMetadata');
