<?php


namespace Google\Service\OSConfig;

class OSPolicyResourceExecResource extends \Google\Model
{
  protected $enforceType = OSPolicyResourceExecResourceExec::class;
  protected $enforceDataType = '';
  protected $validateType = OSPolicyResourceExecResourceExec::class;
  protected $validateDataType = '';

  
  public function setEnforce(OSPolicyResourceExecResourceExec $enforce)
  {
    $this->enforce = $enforce;
  }
  
  public function getEnforce()
  {
    return $this->enforce;
  }
  
  public function setValidate(OSPolicyResourceExecResourceExec $validate)
  {
    $this->validate = $validate;
  }
  
  public function getValidate()
  {
    return $this->validate;
  }
}


class_alias(OSPolicyResourceExecResource::class, 'Google_Service_OSConfig_OSPolicyResourceExecResource');
