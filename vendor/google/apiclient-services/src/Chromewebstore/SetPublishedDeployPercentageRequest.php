<?php


namespace Google\Service\Chromewebstore;

class SetPublishedDeployPercentageRequest extends \Google\Model
{
  
  public $deployPercentage;

  
  public function setDeployPercentage($deployPercentage)
  {
    $this->deployPercentage = $deployPercentage;
  }
  
  public function getDeployPercentage()
  {
    return $this->deployPercentage;
  }
}


class_alias(SetPublishedDeployPercentageRequest::class, 'Google_Service_Chromewebstore_SetPublishedDeployPercentageRequest');
