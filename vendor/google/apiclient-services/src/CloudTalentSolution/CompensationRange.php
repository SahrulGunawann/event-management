<?php


namespace Google\Service\CloudTalentSolution;

class CompensationRange extends \Google\Model
{
  protected $maxCompensationType = Money::class;
  protected $maxCompensationDataType = '';
  protected $minCompensationType = Money::class;
  protected $minCompensationDataType = '';

  
  public function setMaxCompensation(Money $maxCompensation)
  {
    $this->maxCompensation = $maxCompensation;
  }
  
  public function getMaxCompensation()
  {
    return $this->maxCompensation;
  }
  
  public function setMinCompensation(Money $minCompensation)
  {
    $this->minCompensation = $minCompensation;
  }
  
  public function getMinCompensation()
  {
    return $this->minCompensation;
  }
}


class_alias(CompensationRange::class, 'Google_Service_CloudTalentSolution_CompensationRange');
