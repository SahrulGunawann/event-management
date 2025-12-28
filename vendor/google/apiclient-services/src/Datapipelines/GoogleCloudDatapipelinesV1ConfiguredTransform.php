<?php


namespace Google\Service\Datapipelines;

class GoogleCloudDatapipelinesV1ConfiguredTransform extends \Google\Model
{
  protected $configType = GoogleCloudDatapipelinesV1Row::class;
  protected $configDataType = '';
  
  public $uniformResourceName;

  
  public function setConfig(GoogleCloudDatapipelinesV1Row $config)
  {
    $this->config = $config;
  }
  
  public function getConfig()
  {
    return $this->config;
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


class_alias(GoogleCloudDatapipelinesV1ConfiguredTransform::class, 'Google_Service_Datapipelines_GoogleCloudDatapipelinesV1ConfiguredTransform');
