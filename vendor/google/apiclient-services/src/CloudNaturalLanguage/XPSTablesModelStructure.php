<?php


namespace Google\Service\CloudNaturalLanguage;

class XPSTablesModelStructure extends \Google\Collection
{
  protected $collection_key = 'modelParameters';
  protected $modelParametersType = XPSTablesModelStructureModelParameters::class;
  protected $modelParametersDataType = 'array';

  
  public function setModelParameters($modelParameters)
  {
    $this->modelParameters = $modelParameters;
  }
  
  public function getModelParameters()
  {
    return $this->modelParameters;
  }
}


class_alias(XPSTablesModelStructure::class, 'Google_Service_CloudNaturalLanguage_XPSTablesModelStructure');
