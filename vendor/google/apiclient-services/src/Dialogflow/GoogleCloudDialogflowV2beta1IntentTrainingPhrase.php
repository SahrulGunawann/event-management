<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowV2beta1IntentTrainingPhrase extends \Google\Collection
{
  
  public const TYPE_TYPE_UNSPECIFIED = 'TYPE_UNSPECIFIED';
  
  public const TYPE_EXAMPLE = 'EXAMPLE';
  
  public const TYPE_TEMPLATE = 'TEMPLATE';
  protected $collection_key = 'parts';
  
  public $name;
  protected $partsType = GoogleCloudDialogflowV2beta1IntentTrainingPhrasePart::class;
  protected $partsDataType = 'array';
  
  public $timesAddedCount;
  
  public $type;

  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setParts($parts)
  {
    $this->parts = $parts;
  }
  
  public function getParts()
  {
    return $this->parts;
  }
  
  public function setTimesAddedCount($timesAddedCount)
  {
    $this->timesAddedCount = $timesAddedCount;
  }
  
  public function getTimesAddedCount()
  {
    return $this->timesAddedCount;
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


class_alias(GoogleCloudDialogflowV2beta1IntentTrainingPhrase::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowV2beta1IntentTrainingPhrase');
