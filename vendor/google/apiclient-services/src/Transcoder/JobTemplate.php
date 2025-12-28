<?php


namespace Google\Service\Transcoder;

class JobTemplate extends \Google\Model
{
  protected $configType = JobConfig::class;
  protected $configDataType = '';
  
  public $labels;
  
  public $name;

  
  public function setConfig(JobConfig $config)
  {
    $this->config = $config;
  }
  
  public function getConfig()
  {
    return $this->config;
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
}


class_alias(JobTemplate::class, 'Google_Service_Transcoder_JobTemplate');
