<?php


namespace Google\Service\AddressValidation;

class GoogleMapsAddressvalidationV1AddressComponent extends \Google\Model
{
  
  public const CONFIRMATION_LEVEL_CONFIRMATION_LEVEL_UNSPECIFIED = 'CONFIRMATION_LEVEL_UNSPECIFIED';
  
  public const CONFIRMATION_LEVEL_CONFIRMED = 'CONFIRMED';
  
  public const CONFIRMATION_LEVEL_UNCONFIRMED_BUT_PLAUSIBLE = 'UNCONFIRMED_BUT_PLAUSIBLE';
  
  public const CONFIRMATION_LEVEL_UNCONFIRMED_AND_SUSPICIOUS = 'UNCONFIRMED_AND_SUSPICIOUS';
  protected $componentNameType = GoogleMapsAddressvalidationV1ComponentName::class;
  protected $componentNameDataType = '';
  
  public $componentType;
  
  public $confirmationLevel;
  
  public $inferred;
  
  public $replaced;
  
  public $spellCorrected;
  
  public $unexpected;

  
  public function setComponentName(GoogleMapsAddressvalidationV1ComponentName $componentName)
  {
    $this->componentName = $componentName;
  }
  
  public function getComponentName()
  {
    return $this->componentName;
  }
  
  public function setComponentType($componentType)
  {
    $this->componentType = $componentType;
  }
  
  public function getComponentType()
  {
    return $this->componentType;
  }
  
  public function setConfirmationLevel($confirmationLevel)
  {
    $this->confirmationLevel = $confirmationLevel;
  }
  
  public function getConfirmationLevel()
  {
    return $this->confirmationLevel;
  }
  
  public function setInferred($inferred)
  {
    $this->inferred = $inferred;
  }
  
  public function getInferred()
  {
    return $this->inferred;
  }
  
  public function setReplaced($replaced)
  {
    $this->replaced = $replaced;
  }
  
  public function getReplaced()
  {
    return $this->replaced;
  }
  
  public function setSpellCorrected($spellCorrected)
  {
    $this->spellCorrected = $spellCorrected;
  }
  
  public function getSpellCorrected()
  {
    return $this->spellCorrected;
  }
  
  public function setUnexpected($unexpected)
  {
    $this->unexpected = $unexpected;
  }
  
  public function getUnexpected()
  {
    return $this->unexpected;
  }
}


class_alias(GoogleMapsAddressvalidationV1AddressComponent::class, 'Google_Service_AddressValidation_GoogleMapsAddressvalidationV1AddressComponent');
