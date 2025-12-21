<?php


namespace Google\Service\ContainerAnalysis;

class StepResult extends \Google\Model
{
  
  public $attestationContentName;
  
  public $attestationType;
  
  public $name;

  
  public function setAttestationContentName($attestationContentName)
  {
    $this->attestationContentName = $attestationContentName;
  }
  
  public function getAttestationContentName()
  {
    return $this->attestationContentName;
  }
  
  public function setAttestationType($attestationType)
  {
    $this->attestationType = $attestationType;
  }
  
  public function getAttestationType()
  {
    return $this->attestationType;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
}


class_alias(StepResult::class, 'Google_Service_ContainerAnalysis_StepResult');
