<?php


namespace Google\Service\Dataflow;

class BucketOptions extends \Google\Model
{
  protected $exponentialType = Base2Exponent::class;
  protected $exponentialDataType = '';
  protected $linearType = Linear::class;
  protected $linearDataType = '';

  
  public function setExponential(Base2Exponent $exponential)
  {
    $this->exponential = $exponential;
  }
  
  public function getExponential()
  {
    return $this->exponential;
  }
  
  public function setLinear(Linear $linear)
  {
    $this->linear = $linear;
  }
  
  public function getLinear()
  {
    return $this->linear;
  }
}


class_alias(BucketOptions::class, 'Google_Service_Dataflow_BucketOptions');
