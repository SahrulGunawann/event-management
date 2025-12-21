<?php


namespace Google\Service\CloudRun;

class GoogleCloudRunOpV2EnvVar extends \Google\Model
{
  
  public $name;
  
  public $value;
  protected $valueSourceType = GoogleCloudRunOpV2EnvVarSource::class;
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
  
  public function setValueSource(GoogleCloudRunOpV2EnvVarSource $valueSource)
  {
    $this->valueSource = $valueSource;
  }
  
  public function getValueSource()
  {
    return $this->valueSource;
  }
}


class_alias(GoogleCloudRunOpV2EnvVar::class, 'Google_Service_CloudRun_GoogleCloudRunOpV2EnvVar');
