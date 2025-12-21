<?php


namespace Google\Service\CloudNaturalLanguage;

class XPSTablesModelStructureModelParameters extends \Google\Collection
{
  protected $collection_key = 'hyperparameters';
  protected $hyperparametersType = XPSTablesModelStructureModelParametersParameter::class;
  protected $hyperparametersDataType = 'array';

  
  public function setHyperparameters($hyperparameters)
  {
    $this->hyperparameters = $hyperparameters;
  }
  
  public function getHyperparameters()
  {
    return $this->hyperparameters;
  }
}


class_alias(XPSTablesModelStructureModelParameters::class, 'Google_Service_CloudNaturalLanguage_XPSTablesModelStructureModelParameters');
