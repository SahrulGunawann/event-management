<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowCxV3PlaybookInstruction extends \Google\Collection
{
  protected $collection_key = 'steps';
  
  public $guidelines;
  protected $stepsType = GoogleCloudDialogflowCxV3PlaybookStep::class;
  protected $stepsDataType = 'array';

  
  public function setGuidelines($guidelines)
  {
    $this->guidelines = $guidelines;
  }
  
  public function getGuidelines()
  {
    return $this->guidelines;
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


class_alias(GoogleCloudDialogflowCxV3PlaybookInstruction::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowCxV3PlaybookInstruction');
