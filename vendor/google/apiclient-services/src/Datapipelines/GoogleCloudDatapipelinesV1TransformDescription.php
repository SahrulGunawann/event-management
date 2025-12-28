<?php


namespace Google\Service\Datapipelines;

class GoogleCloudDatapipelinesV1TransformDescription extends \Google\Model
{
  
  public $name;
  protected $optionsType = GoogleCloudDatapipelinesV1Schema::class;
  protected $optionsDataType = '';
  
  public $uniformResourceName;

  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setOptions(GoogleCloudDatapipelinesV1Schema $options)
  {
    $this->options = $options;
  }
  
  public function getOptions()
  {
    return $this->options;
  }
  
  public function setUniformResourceName($uniformResourceName)
  {
    $this->uniformResourceName = $uniformResourceName;
  }
  
  public function getUniformResourceName()
  {
    return $this->uniformResourceName;
  }
}


class_alias(GoogleCloudDatapipelinesV1TransformDescription::class, 'Google_Service_Datapipelines_GoogleCloudDatapipelinesV1TransformDescription');
