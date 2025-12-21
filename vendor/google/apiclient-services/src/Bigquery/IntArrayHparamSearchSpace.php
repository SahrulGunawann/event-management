<?php


namespace Google\Service\Bigquery;

class IntArrayHparamSearchSpace extends \Google\Collection
{
  protected $collection_key = 'candidates';
  protected $candidatesType = IntArray::class;
  protected $candidatesDataType = 'array';

  
  public function setCandidates($candidates)
  {
    $this->candidates = $candidates;
  }
  
  public function getCandidates()
  {
    return $this->candidates;
  }
}


class_alias(IntArrayHparamSearchSpace::class, 'Google_Service_Bigquery_IntArrayHparamSearchSpace');
