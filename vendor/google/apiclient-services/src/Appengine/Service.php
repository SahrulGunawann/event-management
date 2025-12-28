<?php


namespace Google\Service\Appengine;

class Service extends \Google\Model
{
  
  public $generatedCustomerMetadata;
  
  public $id;
  
  public $labels;
  
  public $name;
  protected $networkSettingsType = NetworkSettings::class;
  protected $networkSettingsDataType = '';
  protected $splitType = TrafficSplit::class;
  protected $splitDataType = '';

  
  public function setGeneratedCustomerMetadata($generatedCustomerMetadata)
  {
    $this->generatedCustomerMetadata = $generatedCustomerMetadata;
  }
  
  public function getGeneratedCustomerMetadata()
  {
    return $this->generatedCustomerMetadata;
  }
  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setLabels($labels)
  {
    $this->labels = $labels;
  }
  
  public function getLabels()
  {
    return $this->labels;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setNetworkSettings(NetworkSettings $networkSettings)
  {
    $this->networkSettings = $networkSettings;
  }
  
  public function getNetworkSettings()
  {
    return $this->networkSettings;
  }
  
  public function setSplit(TrafficSplit $split)
  {
    $this->split = $split;
  }
  
  public function getSplit()
  {
    return $this->split;
  }
}


class_alias(Service::class, 'Google_Service_Appengine_Service');
