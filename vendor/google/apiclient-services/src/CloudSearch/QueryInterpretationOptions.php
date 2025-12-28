<?php


namespace Google\Service\CloudSearch;

class QueryInterpretationOptions extends \Google\Model
{
  
  public $disableNlInterpretation;
  
  public $disableSupplementalResults;
  
  public $enableVerbatimMode;

  
  public function setDisableNlInterpretation($disableNlInterpretation)
  {
    $this->disableNlInterpretation = $disableNlInterpretation;
  }
  
  public function getDisableNlInterpretation()
  {
    return $this->disableNlInterpretation;
  }
  
  public function setDisableSupplementalResults($disableSupplementalResults)
  {
    $this->disableSupplementalResults = $disableSupplementalResults;
  }
  
  public function getDisableSupplementalResults()
  {
    return $this->disableSupplementalResults;
  }
  
  public function setEnableVerbatimMode($enableVerbatimMode)
  {
    $this->enableVerbatimMode = $enableVerbatimMode;
  }
  
  public function getEnableVerbatimMode()
  {
    return $this->enableVerbatimMode;
  }
}


class_alias(QueryInterpretationOptions::class, 'Google_Service_CloudSearch_QueryInterpretationOptions');
