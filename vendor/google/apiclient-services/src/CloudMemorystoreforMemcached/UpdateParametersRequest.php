<?php


namespace Google\Service\CloudMemorystoreforMemcached;

class UpdateParametersRequest extends \Google\Model
{
  protected $parametersType = MemcacheParameters::class;
  protected $parametersDataType = '';
  
  public $updateMask;

  
  public function setParameters(MemcacheParameters $parameters)
  {
    $this->parameters = $parameters;
  }
  
  public function getParameters()
  {
    return $this->parameters;
  }
  
  public function setUpdateMask($updateMask)
  {
    $this->updateMask = $updateMask;
  }
  
  public function getUpdateMask()
  {
    return $this->updateMask;
  }
}


class_alias(UpdateParametersRequest::class, 'Google_Service_CloudMemorystoreforMemcached_UpdateParametersRequest');
