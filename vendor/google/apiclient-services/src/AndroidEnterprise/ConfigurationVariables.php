<?php


namespace Google\Service\AndroidEnterprise;

class ConfigurationVariables extends \Google\Collection
{
  protected $collection_key = 'variableSet';
  
  public $mcmId;
  protected $variableSetType = VariableSet::class;
  protected $variableSetDataType = 'array';

  
  public function setMcmId($mcmId)
  {
    $this->mcmId = $mcmId;
  }
  
  public function getMcmId()
  {
    return $this->mcmId;
  }
  
  public function setVariableSet($variableSet)
  {
    $this->variableSet = $variableSet;
  }
  
  public function getVariableSet()
  {
    return $this->variableSet;
  }
}


class_alias(ConfigurationVariables::class, 'Google_Service_AndroidEnterprise_ConfigurationVariables');
