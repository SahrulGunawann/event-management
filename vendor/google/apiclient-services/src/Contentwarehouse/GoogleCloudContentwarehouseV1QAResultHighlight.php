<?php


namespace Google\Service\Contentwarehouse;

class GoogleCloudContentwarehouseV1QAResultHighlight extends \Google\Model
{
  
  public $endIndex;
  
  public $startIndex;

  
  public function setEndIndex($endIndex)
  {
    $this->endIndex = $endIndex;
  }
  
  public function getEndIndex()
  {
    return $this->endIndex;
  }
  
  public function setStartIndex($startIndex)
  {
    $this->startIndex = $startIndex;
  }
  
  public function getStartIndex()
  {
    return $this->startIndex;
  }
}


class_alias(GoogleCloudContentwarehouseV1QAResultHighlight::class, 'Google_Service_Contentwarehouse_GoogleCloudContentwarehouseV1QAResultHighlight');
