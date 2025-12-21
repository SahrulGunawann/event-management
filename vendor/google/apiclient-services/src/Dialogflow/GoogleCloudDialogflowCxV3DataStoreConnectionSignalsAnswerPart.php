<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowCxV3DataStoreConnectionSignalsAnswerPart extends \Google\Collection
{
  protected $collection_key = 'supportingIndices';
  
  public $supportingIndices;
  
  public $text;

  
  public function setSupportingIndices($supportingIndices)
  {
    $this->supportingIndices = $supportingIndices;
  }
  
  public function getSupportingIndices()
  {
    return $this->supportingIndices;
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


class_alias(GoogleCloudDialogflowCxV3DataStoreConnectionSignalsAnswerPart::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowCxV3DataStoreConnectionSignalsAnswerPart');
