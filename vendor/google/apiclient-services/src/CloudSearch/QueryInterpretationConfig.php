<?php


namespace Google\Service\CloudSearch;

class QueryInterpretationConfig extends \Google\Model
{
  
  public $forceDisableSupplementalResults;
  
  public $forceVerbatimMode;

  
  public function setForceDisableSupplementalResults($forceDisableSupplementalResults)
  {
    $this->forceDisableSupplementalResults = $forceDisableSupplementalResults;
  }
  
  public function getForceDisableSupplementalResults()
  {
    return $this->forceDisableSupplementalResults;
  }
  
  public function setForceVerbatimMode($forceVerbatimMode)
  {
    $this->forceVerbatimMode = $forceVerbatimMode;
  }
  
  public function getForceVerbatimMode()
  {
    return $this->forceVerbatimMode;
  }
}


class_alias(QueryInterpretationConfig::class, 'Google_Service_CloudSearch_QueryInterpretationConfig');
