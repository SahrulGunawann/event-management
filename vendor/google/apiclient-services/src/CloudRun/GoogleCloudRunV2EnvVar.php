<?php


namespace Google\Service\CloudRun;

class GoogleCloudRunV2EnvVar extends \Google\Model
{
  
  public $name;
  
  public $value;
  protected $valueSourceType = GoogleCloudRunV2EnvVarSource::class;
  protected $valueSourceDataType = '';

  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setValue($value)
  {
    $this->value = $value;
  }
  
  public function getValue()
  {
    return $this->value;
  }
  
  public function setValueSource(GoogleCloudRunV2EnvVarSource $valueSource)
  {
    $this->valueSource = $valueSource;
  }
  
  public function getValueSource()
  {
    return $this->valueSource;
  }
}


class_alias(GoogleCloudRunV2EnvVar::class, 'Google_Service_CloudRun_GoogleCloudRunV2EnvVar');
