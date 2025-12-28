<?php


namespace Google\Service\Transcoder;

class Input extends \Google\Model
{
  protected $attributesType = InputAttributes::class;
  protected $attributesDataType = '';
  
  public $key;
  protected $preprocessingConfigType = PreprocessingConfig::class;
  protected $preprocessingConfigDataType = '';
  
  public $uri;

  
  public function setAttributes(InputAttributes $attributes)
  {
    $this->attributes = $attributes;
  }
  
  public function getAttributes()
  {
    return $this->attributes;
  }
  
  public function setKey($key)
  {
    $this->key = $key;
  }
  
  public function getKey()
  {
    return $this->key;
  }
  
  public function setPreprocessingConfig(PreprocessingConfig $preprocessingConfig)
  {
    $this->preprocessingConfig = $preprocessingConfig;
  }
  
  public function getPreprocessingConfig()
  {
    return $this->preprocessingConfig;
  }
  
  public function setUri($uri)
  {
    $this->uri = $uri;
  }
  
  public function getUri()
  {
    return $this->uri;
  }
}


class_alias(Input::class, 'Google_Service_Transcoder_Input');
