<?php


namespace Google\Service\Contentwarehouse;

class GoogleCloudContentwarehouseV1QAResult extends \Google\Collection
{
  protected $collection_key = 'highlights';
  
  public $confidenceScore;
  protected $highlightsType = GoogleCloudContentwarehouseV1QAResultHighlight::class;
  protected $highlightsDataType = 'array';

  
  public function setConfidenceScore($confidenceScore)
  {
    $this->confidenceScore = $confidenceScore;
  }
  
  public function getConfidenceScore()
  {
    return $this->confidenceScore;
  }
  
  public function setHighlights($highlights)
  {
    $this->highlights = $highlights;
  }
  
  public function getHighlights()
  {
    return $this->highlights;
  }
}


class_alias(GoogleCloudContentwarehouseV1QAResult::class, 'Google_Service_Contentwarehouse_GoogleCloudContentwarehouseV1QAResult');
