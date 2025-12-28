<?php


namespace Google\Service\Dfareporting;

class CustomViewabilityMetric extends \Google\Model
{
  protected $configurationType = CustomViewabilityMetricConfiguration::class;
  protected $configurationDataType = '';
  
  public $id;
  
  public $name;

  
  public function setConfiguration(CustomViewabilityMetricConfiguration $configuration)
  {
    $this->configuration = $configuration;
  }
  
  public function getConfiguration()
  {
    return $this->configuration;
  }
  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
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


class_alias(CustomViewabilityMetric::class, 'Google_Service_Dfareporting_CustomViewabilityMetric');
