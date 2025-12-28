<?php


namespace Google\Service\ServiceManagement;

class SubmitConfigSourceRequest extends \Google\Model
{
  protected $configSourceType = ConfigSource::class;
  protected $configSourceDataType = '';
  
  public $validateOnly;

  
  public function setConfigSource(ConfigSource $configSource)
  {
    $this->configSource = $configSource;
  }
  
  public function getConfigSource()
  {
    return $this->configSource;
  }
  
  public function setValidateOnly($validateOnly)
  {
    $this->validateOnly = $validateOnly;
  }
  
  public function getValidateOnly()
  {
    return $this->validateOnly;
  }
}


class_alias(SubmitConfigSourceRequest::class, 'Google_Service_ServiceManagement_SubmitConfigSourceRequest');
