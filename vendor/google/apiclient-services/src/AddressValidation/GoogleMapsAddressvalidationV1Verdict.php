<?php


namespace Google\Service\AddressValidation;

class GoogleMapsAddressvalidationV1Verdict extends \Google\Model
{
  
  public const GEOCODE_GRANULARITY_GRANULARITY_UNSPECIFIED = 'GRANULARITY_UNSPECIFIED';
  
  public const GEOCODE_GRANULARITY_SUB_PREMISE = 'SUB_PREMISE';
  
  public const GEOCODE_GRANULARITY_PREMISE = 'PREMISE';
  
  public const GEOCODE_GRANULARITY_PREMISE_PROXIMITY = 'PREMISE_PROXIMITY';
  
  public const GEOCODE_GRANULARITY_BLOCK = 'BLOCK';
  
  public const GEOCODE_GRANULARITY_ROUTE = 'ROUTE';
  
  public const GEOCODE_GRANULARITY_OTHER = 'OTHER';
  
  public const INPUT_GRANULARITY_GRANULARITY_UNSPECIFIED = 'GRANULARITY_UNSPECIFIED';
  
  public const INPUT_GRANULARITY_SUB_PREMISE = 'SUB_PREMISE';
  
  public const INPUT_GRANULARITY_PREMISE = 'PREMISE';
  
  public const INPUT_GRANULARITY_PREMISE_PROXIMITY = 'PREMISE_PROXIMITY';
  
  public const INPUT_GRANULARITY_BLOCK = 'BLOCK';
  
  public const INPUT_GRANULARITY_ROUTE = 'ROUTE';
  
  public const INPUT_GRANULARITY_OTHER = 'OTHER';
  
  public const POSSIBLE_NEXT_ACTION_POSSIBLE_NEXT_ACTION_UNSPECIFIED = 'POSSIBLE_NEXT_ACTION_UNSPECIFIED';
  
  public const POSSIBLE_NEXT_ACTION_FIX = 'FIX';
  
  public const POSSIBLE_NEXT_ACTION_CONFIRM_ADD_SUBPREMISES = 'CONFIRM_ADD_SUBPREMISES';
  
  public const POSSIBLE_NEXT_ACTION_CONFIRM = 'CONFIRM';
  
  public const POSSIBLE_NEXT_ACTION_ACCEPT = 'ACCEPT';
  
  public const VALIDATION_GRANULARITY_GRANULARITY_UNSPECIFIED = 'GRANULARITY_UNSPECIFIED';
  
  public const VALIDATION_GRANULARITY_SUB_PREMISE = 'SUB_PREMISE';
  
  public const VALIDATION_GRANULARITY_PREMISE = 'PREMISE';
  
  public const VALIDATION_GRANULARITY_PREMISE_PROXIMITY = 'PREMISE_PROXIMITY';
  
  public const VALIDATION_GRANULARITY_BLOCK = 'BLOCK';
  
  public const VALIDATION_GRANULARITY_ROUTE = 'ROUTE';
  
  public const VALIDATION_GRANULARITY_OTHER = 'OTHER';
  
  public $addressComplete;
  
  public $geocodeGranularity;
  
  public $hasInferredComponents;
  
  public $hasReplacedComponents;
  
  public $hasSpellCorrectedComponents;
  
  public $hasUnconfirmedComponents;
  
  public $inputGranularity;
  
  public $possibleNextAction;
  
  public $validationGranularity;

  
  public function setAddressComplete($addressComplete)
  {
    $this->addressComplete = $addressComplete;
  }
  
  public function getAddressComplete()
  {
    return $this->addressComplete;
  }
  
  public function setGeocodeGranularity($geocodeGranularity)
  {
    $this->geocodeGranularity = $geocodeGranularity;
  }
  
  public function getGeocodeGranularity()
  {
    return $this->geocodeGranularity;
  }
  
  public function setHasInferredComponents($hasInferredComponents)
  {
    $this->hasInferredComponents = $hasInferredComponents;
  }
  
  public function getHasInferredComponents()
  {
    return $this->hasInferredComponents;
  }
  
  public function setHasReplacedComponents($hasReplacedComponents)
  {
    $this->hasReplacedComponents = $hasReplacedComponents;
  }
  
  public function getHasReplacedComponents()
  {
    return $this->hasReplacedComponents;
  }
  
  public function setHasSpellCorrectedComponents($hasSpellCorrectedComponents)
  {
    $this->hasSpellCorrectedComponents = $hasSpellCorrectedComponents;
  }
  
  public function getHasSpellCorrectedComponents()
  {
    return $this->hasSpellCorrectedComponents;
  }
  
  public function setHasUnconfirmedComponents($hasUnconfirmedComponents)
  {
    $this->hasUnconfirmedComponents = $hasUnconfirmedComponents;
  }
  
  public function getHasUnconfirmedComponents()
  {
    return $this->hasUnconfirmedComponents;
  }
  
  public function setInputGranularity($inputGranularity)
  {
    $this->inputGranularity = $inputGranularity;
  }
  
  public function getInputGranularity()
  {
    return $this->inputGranularity;
  }
  
  public function setPossibleNextAction($possibleNextAction)
  {
    $this->possibleNextAction = $possibleNextAction;
  }
  
  public function getPossibleNextAction()
  {
    return $this->possibleNextAction;
  }
  
  public function setValidationGranularity($validationGranularity)
  {
    $this->validationGranularity = $validationGranularity;
  }
  
  public function getValidationGranularity()
  {
    return $this->validationGranularity;
  }
}


class_alias(GoogleMapsAddressvalidationV1Verdict::class, 'Google_Service_AddressValidation_GoogleMapsAddressvalidationV1Verdict');
