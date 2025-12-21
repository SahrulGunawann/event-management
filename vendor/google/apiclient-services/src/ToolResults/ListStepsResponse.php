<?php


namespace Google\Service\ToolResults;

class ListStepsResponse extends \Google\Collection
{
  protected $collection_key = 'steps';
  
  public $nextPageToken;
  protected $stepsType = Step::class;
  protected $stepsDataType = 'array';

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setSteps($steps)
  {
    $this->steps = $steps;
  }
  
  public function getSteps()
  {
    return $this->steps;
  }
}


class_alias(ListStepsResponse::class, 'Google_Service_ToolResults_ListStepsResponse');
