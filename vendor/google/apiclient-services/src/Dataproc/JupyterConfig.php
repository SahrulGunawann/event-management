<?php


namespace Google\Service\Dataproc;

class JupyterConfig extends \Google\Model
{
  
  public const KERNEL_KERNEL_UNSPECIFIED = 'KERNEL_UNSPECIFIED';
  
  public const KERNEL_PYTHON = 'PYTHON';
  
  public const KERNEL_SCALA = 'SCALA';
  
  public $displayName;
  
  public $kernel;

  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setKernel($kernel)
  {
    $this->kernel = $kernel;
  }
  
  public function getKernel()
  {
    return $this->kernel;
  }
}


class_alias(JupyterConfig::class, 'Google_Service_Dataproc_JupyterConfig');
