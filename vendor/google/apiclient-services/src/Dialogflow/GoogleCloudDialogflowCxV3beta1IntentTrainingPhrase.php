<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowCxV3beta1IntentTrainingPhrase extends \Google\Collection
{
  protected $collection_key = 'parts';
  
  public $id;
  protected $partsType = GoogleCloudDialogflowCxV3beta1IntentTrainingPhrasePart::class;
  protected $partsDataType = 'array';
  
  public $repeatCount;

  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setParts($parts)
  {
    $this->parts = $parts;
  }
  
  public function getParts()
  {
    return $this->parts;
  }
  
  public function setRepeatCount($repeatCount)
  {
    $this->repeatCount = $repeatCount;
  }
  
  public function getRepeatCount()
  {
    return $this->repeatCount;
  }
}


class_alias(GoogleCloudDialogflowCxV3beta1IntentTrainingPhrase::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowCxV3beta1IntentTrainingPhrase');
