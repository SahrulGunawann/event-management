<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowCxV3PlaybookStep extends \Google\Collection
{
  protected $collection_key = 'steps';
  protected $stepsType = GoogleCloudDialogflowCxV3PlaybookStep::class;
  protected $stepsDataType = 'array';
  
  public $text;

  
  public function setSteps($steps)
  {
    $this->steps = $steps;
  }
  
  public function getSteps()
  {
    return $this->steps;
  }
  
  public function setText($text)
  {
    $this->text = $text;
  }
  
  public function getText()
  {
    return $this->text;
  }
}


class_alias(GoogleCloudDialogflowCxV3PlaybookStep::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowCxV3PlaybookStep');
