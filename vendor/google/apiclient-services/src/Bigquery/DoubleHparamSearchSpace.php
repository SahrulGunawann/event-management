<?php


namespace Google\Service\Bigquery;

class DoubleHparamSearchSpace extends \Google\Model
{
  protected $candidatesType = DoubleCandidates::class;
  protected $candidatesDataType = '';
  protected $rangeType = DoubleRange::class;
  protected $rangeDataType = '';

  
  public function setCandidates(DoubleCandidates $candidates)
  {
    $this->candidates = $candidates;
  }
  
  public function getCandidates()
  {
    return $this->candidates;
  }
  
  public function setRange(DoubleRange $range)
  {
    $this->range = $range;
  }
  
  public function getRange()
  {
    return $this->range;
  }
}


class_alias(DoubleHparamSearchSpace::class, 'Google_Service_Bigquery_DoubleHparamSearchSpace');
