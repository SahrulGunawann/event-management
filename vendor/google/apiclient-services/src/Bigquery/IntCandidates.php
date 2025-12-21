<?php


namespace Google\Service\Bigquery;

class IntCandidates extends \Google\Collection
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


class_alias(IntCandidates::class, 'Google_Service_Bigquery_IntCandidates');
