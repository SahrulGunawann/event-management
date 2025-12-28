<?php


namespace Google\Service\MyBusinessPlaceActions;

class FeeDetails extends \Google\Model
{
  protected $baseFeeType = MinimumFee::class;
  protected $baseFeeDataType = '';
  protected $fixedFeeType = FixedFee::class;
  protected $fixedFeeDataType = '';
  protected $noFeeType = NoFee::class;
  protected $noFeeDataType = '';

  
  public function setBaseFee(MinimumFee $baseFee)
  {
    $this->baseFee = $baseFee;
  }
  
  public function getBaseFee()
  {
    return $this->baseFee;
  }
  
  public function setFixedFee(FixedFee $fixedFee)
  {
    $this->fixedFee = $fixedFee;
  }
  
  public function getFixedFee()
  {
    return $this->fixedFee;
  }
  
  public function setNoFee(NoFee $noFee)
  {
    $this->noFee = $noFee;
  }
  
  public function getNoFee()
  {
    return $this->noFee;
  }
}


class_alias(FeeDetails::class, 'Google_Service_MyBusinessPlaceActions_FeeDetails');
