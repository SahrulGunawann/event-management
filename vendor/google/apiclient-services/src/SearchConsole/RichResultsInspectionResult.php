<?php


namespace Google\Service\SearchConsole;

class RichResultsInspectionResult extends \Google\Collection
{
  
  public const VERDICT_VERDICT_UNSPECIFIED = 'VERDICT_UNSPECIFIED';
  
  public const VERDICT_PASS = 'PASS';
  
  public const VERDICT_PARTIAL = 'PARTIAL';
  
  public const VERDICT_FAIL = 'FAIL';
  
  public const VERDICT_NEUTRAL = 'NEUTRAL';
  protected $collection_key = 'detectedItems';
  protected $detectedItemsType = DetectedItems::class;
  protected $detectedItemsDataType = 'array';
  
  public $verdict;

  
  public function setDetectedItems($detectedItems)
  {
    $this->detectedItems = $detectedItems;
  }
  
  public function getDetectedItems()
  {
    return $this->detectedItems;
  }
  
  public function setVerdict($verdict)
  {
    $this->verdict = $verdict;
  }
  
  public function getVerdict()
  {
    return $this->verdict;
  }
}


class_alias(RichResultsInspectionResult::class, 'Google_Service_SearchConsole_RichResultsInspectionResult');
