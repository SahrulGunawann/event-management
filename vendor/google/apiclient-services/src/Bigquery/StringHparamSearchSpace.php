<?php


namespace Google\Service\Bigquery;

class StringHparamSearchSpace extends \Google\Collection
{
  protected $collection_key = 'candidates';
  
  public $candidates;

  
  public function setCandidates($candidates)
  {
    $this->candidates = $candidates;
  }
  
  public function getCandidates()
  {
    return $this->candidates;
  }
}


class_alias(StringHparamSearchSpace::class, 'Google_Service_Bigquery_StringHparamSearchSpace');
