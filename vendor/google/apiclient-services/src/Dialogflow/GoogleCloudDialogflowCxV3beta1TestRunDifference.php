<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowCxV3beta1TestRunDifference extends \Google\Model
{
  
  public const TYPE_DIFF_TYPE_UNSPECIFIED = 'DIFF_TYPE_UNSPECIFIED';
  
  public const TYPE_INTENT = 'INTENT';
  
  public const TYPE_PAGE = 'PAGE';
  
  public const TYPE_PARAMETERS = 'PARAMETERS';
  
  public const TYPE_UTTERANCE = 'UTTERANCE';
  
  public const TYPE_FLOW = 'FLOW';
  
  public $description;
  
  public $type;

  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
}


class_alias(GoogleCloudDialogflowCxV3beta1TestRunDifference::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowCxV3beta1TestRunDifference');
