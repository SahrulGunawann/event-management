<?php


namespace Google\Service\Bigquery;

class DoubleCandidates extends \Google\Collection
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


class_alias(DoubleCandidates::class, 'Google_Service_Bigquery_DoubleCandidates');
