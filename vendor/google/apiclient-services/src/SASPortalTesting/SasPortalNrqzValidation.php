<?php


namespace Google\Service\SASPortalTesting;

class SasPortalNrqzValidation extends \Google\Model
{
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_DRAFT = 'DRAFT';
  
  public const STATE_FINAL = 'FINAL';
  
  public $caseId;
  
  public $cpiId;
  
  public $latitude;
  
  public $longitude;
  
  public $state;

  
  public function setCaseId($caseId)
  {
    $this->caseId = $caseId;
  }
  
  public function getCaseId()
  {
    return $this->caseId;
  }
  
  public function setCpiId($cpiId)
  {
    $this->cpiId = $cpiId;
  }
  
  public function getCpiId()
  {
    return $this->cpiId;
  }
  public function setLatitude($latitude)
  {
    $this->latitude = $latitude;
  }
  public function getLatitude()
  {
    return $this->latitude;
  }
  public function setLongitude($longitude)
  {
    $this->longitude = $longitude;
  }
  public function getLongitude()
  {
    return $this->longitude;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
}


class_alias(SasPortalNrqzValidation::class, 'Google_Service_SASPortalTesting_SasPortalNrqzValidation');
