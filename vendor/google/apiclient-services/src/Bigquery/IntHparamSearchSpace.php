<?php


namespace Google\Service\Bigquery;

class IntHparamSearchSpace extends \Google\Model
{
  protected $candidatesType = IntCandidates::class;
  protected $candidatesDataType = '';
  protected $rangeType = IntRange::class;
  protected $rangeDataType = '';

  
  public function setCandidates(IntCandidates $candidates)
  {
    $this->candidates = $candidates;
  }
  
  public function getCandidates()
  {
    return $this->candidates;
  }
  
  public function setRange(IntRange $range)
  {
    $this->range = $range;
  }
  
  public function getRange()
  {
    return $this->range;
  }
}


class_alias(IntHparamSearchSpace::class, 'Google_Service_Bigquery_IntHparamSearchSpace');
