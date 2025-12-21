<?php


namespace Google\Service\CloudHealthcare;

class ValidationConfig extends \Google\Collection
{
  protected $collection_key = 'enabledImplementationGuides';
  
  public $disableFhirpathValidation;
  
  public $disableProfileValidation;
  
  public $disableReferenceTypeValidation;
  
  public $disableRequiredFieldValidation;
  
  public $enabledImplementationGuides;

  
  public function setDisableFhirpathValidation($disableFhirpathValidation)
  {
    $this->disableFhirpathValidation = $disableFhirpathValidation;
  }
  
  public function getDisableFhirpathValidation()
  {
    return $this->disableFhirpathValidation;
  }
  
  public function setDisableProfileValidation($disableProfileValidation)
  {
    $this->disableProfileValidation = $disableProfileValidation;
  }
  
  public function getDisableProfileValidation()
  {
    return $this->disableProfileValidation;
  }
  
  public function setDisableReferenceTypeValidation($disableReferenceTypeValidation)
  {
    $this->disableReferenceTypeValidation = $disableReferenceTypeValidation;
  }
  
  public function getDisableReferenceTypeValidation()
  {
    return $this->disableReferenceTypeValidation;
  }
  
  public function setDisableRequiredFieldValidation($disableRequiredFieldValidation)
  {
    $this->disableRequiredFieldValidation = $disableRequiredFieldValidation;
  }
  
  public function getDisableRequiredFieldValidation()
  {
    return $this->disableRequiredFieldValidation;
  }
  
  public function setEnabledImplementationGuides($enabledImplementationGuides)
  {
    $this->enabledImplementationGuides = $enabledImplementationGuides;
  }
  
  public function getEnabledImplementationGuides()
  {
    return $this->enabledImplementationGuides;
  }
}


class_alias(ValidationConfig::class, 'Google_Service_CloudHealthcare_ValidationConfig');
