<?php


namespace Google\Service\CloudTalentSolution;

class Tenant extends \Google\Model
{
  
  public $externalId;
  
  public $name;

  
  public function setExternalId($externalId)
  {
    $this->externalId = $externalId;
  }
  
  public function getExternalId()
  {
    return $this->externalId;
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


class_alias(Tenant::class, 'Google_Service_CloudTalentSolution_Tenant');
