<?php


namespace Google\Service\SaaSServiceManagement;

class Provision extends \Google\Collection
{
  protected $collection_key = 'inputVariables';
  protected $inputVariablesType = UnitVariable::class;
  protected $inputVariablesDataType = 'array';
  
  public $release;

  
  public function setInputVariables($inputVariables)
  {
    $this->inputVariables = $inputVariables;
  }
  
  public function getInputVariables()
  {
    return $this->inputVariables;
  }
  
  public function setRelease($release)
  {
    $this->release = $release;
  }
  
  public function getRelease()
  {
    return $this->release;
  }
}


class_alias(Provision::class, 'Google_Service_SaaSServiceManagement_Provision');
