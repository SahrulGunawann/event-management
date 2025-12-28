<?php


namespace Google\Service\Contactcenterinsights;

class GoogleCloudContactcenterinsightsV1alpha1DialogflowInteractionData extends \Google\Model
{
  
  public $confidence;
  
  public $dialogflowIntentId;

  
  public function setConfidence($confidence)
  {
    $this->confidence = $confidence;
  }
  
  public function getConfidence()
  {
    return $this->confidence;
  }
  
  public function setDialogflowIntentId($dialogflowIntentId)
  {
    $this->dialogflowIntentId = $dialogflowIntentId;
  }
  
  public function getDialogflowIntentId()
  {
    return $this->dialogflowIntentId;
  }
}


class_alias(GoogleCloudContactcenterinsightsV1alpha1DialogflowInteractionData::class, 'Google_Service_Contactcenterinsights_GoogleCloudContactcenterinsightsV1alpha1DialogflowInteractionData');
