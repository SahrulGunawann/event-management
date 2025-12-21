<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowV2MessageAnnotation extends \Google\Collection
{
  protected $collection_key = 'parts';
  
  public $containEntities;
  protected $partsType = GoogleCloudDialogflowV2AnnotatedMessagePart::class;
  protected $partsDataType = 'array';

  
  public function setContainEntities($containEntities)
  {
    $this->containEntities = $containEntities;
  }
  
  public function getContainEntities()
  {
    return $this->containEntities;
  }
  
  public function setParts($parts)
  {
    $this->parts = $parts;
  }
  
  public function getParts()
  {
    return $this->parts;
  }
}


class_alias(GoogleCloudDialogflowV2MessageAnnotation::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowV2MessageAnnotation');
