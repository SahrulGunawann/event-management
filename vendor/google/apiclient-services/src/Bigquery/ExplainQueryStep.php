<?php


namespace Google\Service\Bigquery;

class ExplainQueryStep extends \Google\Collection
{
  protected $collection_key = 'substeps';
  
  public $kind;
  
  public $substeps;

  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setSubsteps($substeps)
  {
    $this->substeps = $substeps;
  }
  
  public function getSubsteps()
  {
    return $this->substeps;
  }
}


class_alias(ExplainQueryStep::class, 'Google_Service_Bigquery_ExplainQueryStep');
