<?php


namespace Google\Service\Dataflow;

class DynamicSourceSplit extends \Google\Model
{
  protected $primaryType = DerivedSource::class;
  protected $primaryDataType = '';
  protected $residualType = DerivedSource::class;
  protected $residualDataType = '';

  
  public function setPrimary(DerivedSource $primary)
  {
    $this->primary = $primary;
  }
  
  public function getPrimary()
  {
    return $this->primary;
  }
  
  public function setResidual(DerivedSource $residual)
  {
    $this->residual = $residual;
  }
  
  public function getResidual()
  {
    return $this->residual;
  }
}


class_alias(DynamicSourceSplit::class, 'Google_Service_Dataflow_DynamicSourceSplit');
