<?php


namespace Google\Service\CloudRedis;

class ImportInstanceRequest extends \Google\Model
{
  protected $inputConfigType = InputConfig::class;
  protected $inputConfigDataType = '';

  
  public function setInputConfig(InputConfig $inputConfig)
  {
    $this->inputConfig = $inputConfig;
  }
  
  public function getInputConfig()
  {
    return $this->inputConfig;
  }
}


class_alias(ImportInstanceRequest::class, 'Google_Service_CloudRedis_ImportInstanceRequest');
