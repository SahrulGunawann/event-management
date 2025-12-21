<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowCxV3beta1ResponseMessageText extends \Google\Collection
{
  protected $collection_key = 'text';
  
  public $allowPlaybackInterruption;
  
  public $text;

  
  public function setAllowPlaybackInterruption($allowPlaybackInterruption)
  {
    $this->allowPlaybackInterruption = $allowPlaybackInterruption;
  }
  
  public function getAllowPlaybackInterruption()
  {
    return $this->allowPlaybackInterruption;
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


class_alias(GoogleCloudDialogflowCxV3beta1ResponseMessageText::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowCxV3beta1ResponseMessageText');
