<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowCxV3UserUtterance extends \Google\Model
{
  
  public $text;

  
  public function setText($text)
  {
    $this->text = $text;
  }
  
  public function getText()
  {
    return $this->text;
  }
}


class_alias(GoogleCloudDialogflowCxV3UserUtterance::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowCxV3UserUtterance');
