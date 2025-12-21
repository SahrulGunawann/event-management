<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowCxV3beta1BargeInConfig extends \Google\Model
{
  
  public $noBargeInDuration;
  
  public $totalDuration;

  
  public function setNoBargeInDuration($noBargeInDuration)
  {
    $this->noBargeInDuration = $noBargeInDuration;
  }
  
  public function getNoBargeInDuration()
  {
    return $this->noBargeInDuration;
  }
  
  public function setTotalDuration($totalDuration)
  {
    $this->totalDuration = $totalDuration;
  }
  
  public function getTotalDuration()
  {
    return $this->totalDuration;
  }
}


class_alias(GoogleCloudDialogflowCxV3beta1BargeInConfig::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowCxV3beta1BargeInConfig');
